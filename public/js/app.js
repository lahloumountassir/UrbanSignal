document.addEventListener('DOMContentLoaded',()=>{
 const button=document.getElementById('suggest');if(!button)return;
 const result=document.getElementById('assistant-result');const description=document.getElementById('description');
 button.addEventListener('click',async()=>{
  result.hidden=false;const text=description.value.trim();if(text.length<10){result.textContent='Veuillez saisir au moins 10 caractères.';description.focus();return;}
  button.disabled=true;result.textContent='Analyse en cours…';
  try{const response=await fetch(button.dataset.url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({description:text})});if(!response.ok)throw new Error(String(response.status));const data=await response.json();
   if(description.value.trim()!==text){result.textContent='La description a changé. Relancez l’analyse.';return;}
   document.getElementById('category').value=data.category;document.getElementById('priority').value=data.priority;
   const source={local:'IA locale · Bayes naïf',openai:'IA via API',fallback:'Mode local (API indisponible)'}[data.source]||'Suggestion';result.textContent=['category','priority'].map(id=>document.getElementById(id).selectedOptions[0].text).join(' · ')+'\n'+source+'\n'+data.advice+'\nVérifiez les champs proposés avant l’envoi.';
  }catch(error){result.textContent='Analyse indisponible. Vous pouvez sélectionner les champs manuellement.';}finally{button.disabled=false;}
 });
});
