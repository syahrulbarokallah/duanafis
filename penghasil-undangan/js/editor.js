// Minimal editor interaction: add text, add image, basic selection, translate-only drag
(function(){
  const canvas = document.getElementById('canvasBoard');
  const workspace = document.getElementById('workspaceArea');
  const gallery = document.getElementById('galleryList');
  const addTextBtn = document.getElementById('addTextBtn');
  const addImageInput = document.getElementById('addImageInput');
  const zoomIn = document.getElementById('zoomIn');
  const zoomOut = document.getElementById('zoomOut');
  const zoomLevel = document.getElementById('zoomLevel');
  let scale = 1;
  let selected = null;

  function toCanvasPos(evt){
    const rect = canvas.getBoundingClientRect();
    const x = (evt.clientX - rect.left)/scale;
    const y = (evt.clientY - rect.top)/scale;
    return {x,y};
  }

  function makeText(text){
    const div = document.createElement('div');
    div.className = 'canvas-object';
    div.contentEditable = true;
    div.style.left = '40px';
    div.style.top = '40px';
    div.style.fontSize = '28px';
    div.style.fontFamily = "Monotype Corsiva, 'Times New Roman', serif";
    div.innerText = text || 'Tulis disini';
    canvas.appendChild(div);
    makeDraggable(div);
    selectObject(div);
    return div;
  }

  function makeImage(src){
    const img = document.createElement('img');
    img.className = 'canvas-object';
    img.src = src;
    img.style.left = '60px';
    img.style.top = '60px';
    img.style.maxWidth = '240px';
    img.style.maxHeight = '240px';
    img.draggable = false;
    canvas.appendChild(img);
    makeDraggable(img);
    selectObject(img);
    return img;
  }

  function makeDraggable(el){
    let dragging = false; let start = {x:0,y:0};
    el.addEventListener('pointerdown', (e)=>{
      e.preventDefault();
      dragging = true;
      el.setPointerCapture(e.pointerId);
      start = toCanvasPos(e);
      start.elX = parseFloat(el.style.left) || 0;
      start.elY = parseFloat(el.style.top) || 0;
      selectObject(el);
    });
    window.addEventListener('pointermove', (e)=>{
      if(!dragging) return;
      const p = toCanvasPos(e);
      const dx = p.x - start.x; const dy = p.y - start.y;
      el.style.left = (start.elX + dx) + 'px';
      el.style.top = (start.elY + dy) + 'px';
    });
    window.addEventListener('pointerup', (e)=>{ dragging=false; try{ e.target.releasePointerCapture && e.target.releasePointerCapture(e.pointerId);}catch(e){} });
  }

  function selectObject(el){
    if(selected) selected.style.outline = '';
    selected = el;
    if(selected) selected.style.outline = '2px dashed rgba(0,0,0,0.12)';
  }

  addTextBtn.addEventListener('click', ()=> makeText('Tambah teks'));

  addImageInput.addEventListener('change', (e)=>{
    const f = e.target.files && e.target.files[0];
    if(!f) return;
    const reader = new FileReader();
    reader.onload = function(ev){ makeImage(ev.target.result); }
    reader.readAsDataURL(f);
    e.target.value = '';
  });

  gallery.querySelectorAll('.gallery-item').forEach(item=>{
    item.addEventListener('dragstart', (e)=>{
      e.dataTransfer.setData('text/plain', item.dataset.src);
    });
  });

  canvas.addEventListener('dragover', (e)=> e.preventDefault());
  canvas.addEventListener('drop', (e)=>{
    e.preventDefault();
    const src = e.dataTransfer.getData('text/plain');
    if(src) makeImage(src);
  });

  zoomIn.addEventListener('click', ()=>{ scale = Math.min(2, scale + 0.1); canvas.style.transform = `scale(${scale})`; zoomLevel.innerText = Math.round(scale*100)+'%'; });
  zoomOut.addEventListener('click', ()=>{ scale = Math.max(0.3, scale - 0.1); canvas.style.transform = `scale(${scale})`; zoomLevel.innerText = Math.round(scale*100)+'%'; });

  // initial sample
  makeText('Selamat Datang');
})();
