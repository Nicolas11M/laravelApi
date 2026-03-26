<h1 class="titulo">🛒 Tienda</h1>

<div id="carrito"></div>
<div id="total"></div>

@if($products->isEmpty())
    <p style="text-align:center;">No hay productos</p>
@else
<div class="productos">
@foreach ($products as $product)
    <div class="card-producto">

        <!-- IMAGEN -->
        <div class="img-container">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSp-7WmGrclnPy4Y7vQMYkdkORBUeQcmyVigw&s" alt="">
        </div>

        <!-- INFO -->
        <h3>{{ $product->name }}</h3>
        <p class="precio">$ {{ $product->price }}</p>

        <button onclick='agregarAlCarrito(@json($product))'>
            Añadir
        </button>
    </div>
@endforeach
</div>
@endif  

<style>
body {
    font-family: 'Helvetica Neue', Arial, sans-serif;
    margin: 0;
    background: #f7f7f7;
    color: #111;
}

/* HEADER */
.titulo {
    text-align: center;
    background: white;
    color: black;
    padding: 20px;
    font-weight: 600;
    border-bottom: 1px solid #eee;
}

/* GRID */
.productos {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 20px;
    padding: 20px;
}

/* CARD */
.card-producto {
    background: white;
    border-radius: 10px;
    padding: 10px;
    border: 1px solid #eee;
    transition: 0.2s;
}

.card-producto:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

/* IMAGEN */
.img-container {
    width: 100%;
    height: 200px;
    background: #f0f0f0;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 10px;
}

.img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* TEXTO */
.card-producto h3 {
    font-size: 14px;
    margin: 5px 0;
}

.precio {
    font-weight: bold;
    margin-bottom: 10px;
}

/* BOTON */
.card-producto button {
    width: 100%;
    background: black;
    border: none;
    color: white;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
}

.card-producto button:hover {
    background: #333;
}

/* CARRITO */
#carrito {
    padding: 20px;
}

/* CARD CARRITO */
.card {
    background: white;
    margin-bottom: 10px;
    padding: 15px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #eee;
}

.nombre {
    font-weight: 500;
}

/* CONTROLES */
.controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn {
    width: 30px;
    height: 30px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
}

.btn:hover {
    background: #f0f0f0;
}

/* BOTON ELIMINAR */
.eliminar {
    border: 1px solid #ff4d4d;
    color: #ff4d4d;
}

.eliminar:hover {
    background: #ff4d4d;
    color: white;
}

/* TOTAL */
#total {
    background: white;
    padding: 15px;
    font-size: 18px;
    font-weight: bold;
    position: sticky;
    bottom: 0;
    text-align: center;
    border-top: 1px solid #ddd;
}
</style>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

mostrarCarrito();

function agregarAlCarrito(product){
    let posicion = carrito.findIndex(item => Number(item.id) === Number(product.id));

    if (posicion === -1) {
        product.cantidad = 1;
        carrito.push(product);
    } else {
        carrito[posicion].cantidad++;
    }

    guardar();
    
}

function sumar(id){
    let item = carrito.find(p => Number(p.id) === Number(id));
    if(item){
        item.cantidad++;
        guardar();
    }
}

function restar(id){
    let index = carrito.findIndex(p => Number(p.id) === Number(id));

    if(index !== -1){
        carrito[index].cantidad--;

        if(carrito[index].cantidad <= 0){
            carrito.splice(index,1);
        }

        guardar();
    }
}

/* NUEVO: eliminar producto */
function eliminar(id){
    let index = carrito.findIndex(p => Number(p.id) === Number(id));

    if(index !== -1){
        carrito.splice(index, 1);
        guardar();
    }
}

function guardar(){
    localStorage.setItem("carrito", JSON.stringify(carrito));
    mostrarCarrito();
}

function mostrarCarrito(){
    let div = document.getElementById("carrito");
    let total = 0;

    div.innerHTML = '';

    carrito.forEach(item => {
        let subtotal = item.price * item.cantidad;
        total += subtotal;

        div.innerHTML += `
        <div class="card">
            <div>
                <div class="nombre">${item.name}</div>
                <div class="precio">$${item.price}</div>
                <div>Subtotal: $${subtotal}</div>
            </div>

            <div class="controls">
                <button class="btn" onclick="restar(${item.id})">-</button>
                <span>${item.cantidad}</span>
                <button class="btn" onclick="sumar(${item.id})">+</button>
            </div>
        </div>
        `;
    });

    document.getElementById("total").innerHTML = "Total: $" + total;

  
    div.innerHTML += `
        <div class="checkout">
            <a href="/checkout">Continuar al pago</a>
        </div>
    `;
}
</script>