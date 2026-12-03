const $id = id => document.getElementById(id);
let busy = false;
$id('endpoint').textContent = CONFIG.api;
function message(text, error=false) {
    $id('message').textContent = text;
    $id('message').className = 'status alert ' + (error ? 'alert-danger' : 'alert-success');
}
async function call(method, path, body) {
    try {
        const r = await window.request(method, path, body);
        $id('inspector').textContent = `${method} ${path} | HTTP ${r.status}\n` + JSON.stringify(r.data,null,2);
        if (r.status < 200 || r.status >= 300) throw new Error(r.data?.error || 'Error HTTP ' + r.status);
        return r.data?.data;
    } catch (e) {
        if (e instanceof TypeError || e.name === 'TimeoutError') {
            $id('inspector').textContent = `${method} ${path} | sin respuesta accesible`;
            throw new Error('Revise que la API este activa y CORS permita Origin: null para archivos locales.');
        }
        throw e;
    }
}
function makeButton(label, handler, danger=false) {
    const b=document.createElement('button'); b.type='button'; b.className='btn btn-sm '+(danger?'btn-danger':'btn-outline'); b.textContent=label; b.addEventListener('click',()=>run(handler)); return b;
}
function addRow(body, values, actions) {
    const tr=document.createElement('tr');
    for (const value of values) {
        const td=document.createElement('td'); td.textContent=String(value); tr.append(td);
    }
    const td=document.createElement('td'); td.className='actions'; td.append(...actions); tr.append(td); body.append(tr);
}
function emptyRow(body, cols, text) {
    const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=cols;td.textContent=text;tr.append(td);body.append(tr);
}
function resetForm() { const form=$id('productForm'); form.reset(); form.elements.id.value=''; $id('formTitle').textContent='Nuevo producto'; }
function resetCategoryForm() { const form=$id('categoryForm'); form.reset(); form.elements.id.value=''; $id('catTitle').textContent='Nueva categoria'; }

async function loadCategorias() {
    const list=await call('GET','/categorias');
    const body=$id('catRows'); body.replaceChildren();
    const select=$id('categoria_id'), current=select.value; select.replaceChildren();
    for (const row of list) {
        addRow(body, [row.id,row.nombre,row.descripcion], [
            makeButton('Editar',async()=>{const form=$id('categoryForm'); form.elements.id.value=row.id; form.elements.nombre.value=row.nombre; form.elements.descripcion.value=row.descripcion; $id('catTitle').textContent='Editar categoria '+row.id; form.elements.nombre.focus();}),
            makeButton('Eliminar',async()=>{if(!confirm('Eliminar '+row.nombre+'?')) return; await call('DELETE','/categorias/'+row.id); resetCategoryForm(); await loadCategorias(); message('Categoria eliminada.');},true)
        ]);
        const option=document.createElement('option'); option.value=String(row.id); option.textContent=row.nombre; select.append(option);
    }
    if (!list.length) emptyRow(body,4,'No hay categorias.');
    select.value=current;
}
async function loadProductos() {
    const list=await call('GET','/productos');
    const body=$id('rows'); body.replaceChildren();
    for (const row of list) {
        addRow(body, [row.id,row.nombre,row.precio,row.existencias,row.categoria], [
            makeButton('Editar',async()=>{const form=$id('productForm'); form.elements.id.value=row.id; form.elements.nombre.value=row.nombre; form.elements.precio.value=row.precio; form.elements.existencias.value=row.existencias; form.elements.categoria_id.value=String(row.categoria_id); $id('formTitle').textContent='Editar producto '+row.id; form.elements.nombre.focus();}),
            makeButton('Eliminar',async()=>{if(!confirm('Eliminar '+row.nombre+'?')) return; await call('DELETE','/productos/'+row.id); resetForm(); await loadProductos(); message('Producto eliminado.');},true)
        ]);
    }
    if (!list.length) emptyRow(body,6,'No hay productos.');
}
async function run(work) {
    if(busy)return; busy=true;
    const buttons=[...document.querySelectorAll('button')]; buttons.forEach(b=>b.disabled=true);
    try {await work();} catch(e){message(e.message,true);} finally {busy=false; buttons.forEach(b=>b.disabled=false);}
}
$id('reload').addEventListener('click',()=>run(async()=>{await loadCategorias();await loadProductos();message('Listado actualizado.');}));
$id('cancel').addEventListener('click',resetForm);
$id('catCancel').addEventListener('click',resetCategoryForm);
$id('productForm').addEventListener('submit',e=>{e.preventDefault();run(async()=>{
    const form=e.currentTarget; const id=form.elements.id.value;
    const data={nombre:form.elements.nombre.value,precio:form.elements.precio.value,existencias:form.elements.existencias.value,categoria_id:form.elements.categoria_id.value};
    await call(id?'PUT':'POST','/productos'+(id?'/'+id:''),data);
    resetForm(); await loadProductos(); message(id?'Producto actualizado.':'Producto creado.');
});});
$id('categoryForm').addEventListener('submit',e=>{e.preventDefault();run(async()=>{
    const form=e.currentTarget; const id=form.elements.id.value;
    const data={nombre:form.elements.nombre.value,descripcion:form.elements.descripcion.value};
    await call(id?'PUT':'POST','/categorias'+(id?'/'+id:''),data);
    resetCategoryForm(); await loadCategorias(); await loadProductos(); message(id?'Categoria actualizada.':'Categoria creada.');
});});
run(async()=>{await loadCategorias();await loadProductos();});
