/**
 * admin/js/api.js - Couche d'accès à l'API
 */
const API_BASE = '/api/index.php';

async function apiRequest(resource, method='GET', body=null, id=null, extraParams='') {
  let url = `${API_BASE}?resource=${resource}`;
  if (id) url += `&id=${id}`;
  if (extraParams) url += `&${extraParams}`;
  const opts = { method, headers: { 'Content-Type':'application/json', 'X-CSRF-Token': window.CSRF_TOKEN??'' } };
  if (body) opts.body = JSON.stringify(body);
  const r = await fetch(url, opts);
  const data = await r.json();
  if (!r.ok) throw new Error(data.error ?? `Erreur HTTP ${r.status}`);
  return data;
}

const Profil         = { get:()=>apiRequest('profil'), update:(b)=>apiRequest('profil','PUT',b) };
const Competences    = { getAll:(c)=>apiRequest('competences'+(c?`&categorie=${c}`:'')), create:(b)=>apiRequest('competences','POST',b), update:(id,b)=>apiRequest('competences','PUT',b,id), remove:(id)=>apiRequest('competences','DELETE',null,id) };
const Projets        = { getAll:()=>apiRequest('projets'), create:(b)=>apiRequest('projets','POST',b), update:(id,b)=>apiRequest('projets','PUT',b,id), remove:(id)=>apiRequest('projets','DELETE',null,id) };
const Experiences    = { getAll:()=>apiRequest('experiences'), create:(b)=>apiRequest('experiences','POST',b), update:(id,b)=>apiRequest('experiences','PUT',b,id), remove:(id)=>apiRequest('experiences','DELETE',null,id) };
const Veille         = { getAll:()=>apiRequest('veille'), create:(b)=>apiRequest('veille','POST',b), update:(id,b)=>apiRequest('veille','PUT',b,id), remove:(id)=>apiRequest('veille','DELETE',null,id) };
const VeilleConfig   = { get:()=>apiRequest('veille-config'), update:(b)=>apiRequest('veille-config','PUT',b) };
const VeilleEdit     = { getAll:()=>apiRequest('veille-editoriale'), create:(b)=>apiRequest('veille-editoriale','POST',b), update:(id,b)=>apiRequest('veille-editoriale','PUT',b,id), remove:(id)=>apiRequest('veille-editoriale','DELETE',null,id) };
const VeilleSections = { getAll:()=>apiRequest('veille-sections'), create:(b)=>apiRequest('veille-sections','POST',b), update:(id,b)=>apiRequest('veille-sections','PUT',b,id), remove:(id)=>apiRequest('veille-sections','DELETE',null,id) };
const Synthese       = { getAll:()=>apiRequest('synthese'), create:(b)=>apiRequest('synthese','POST',b), update:(id,b)=>apiRequest('synthese','PUT',b,id), remove:(id)=>apiRequest('synthese','DELETE',null,id) };
const Certifications = { getAll:()=>apiRequest('certifications'), create:(b)=>apiRequest('certifications','POST',b), update:(id,b)=>apiRequest('certifications','PUT',b,id), remove:(id)=>apiRequest('certifications','DELETE',null,id) };
const Theme          = { get:()=>apiRequest('theme'), update:(b)=>apiRequest('theme','PUT',b) };
const Admin          = {
  changePassword:(b)=>apiRequest('change-password','POST',b),
  uploadPhoto: async(fd)=>{ const r=await fetch(`${API_BASE}?resource=upload-photo`,{method:'POST',headers:{'X-CSRF-Token':window.CSRF_TOKEN??''},body:fd}); const d=await r.json(); if(!r.ok) throw new Error(d.error??'Erreur'); return d; }
};
