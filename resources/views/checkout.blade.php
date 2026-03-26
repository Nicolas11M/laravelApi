<h1>Checkout</h1>

<div class="resumen">
    <form action="/checkout" method="post">
        @csrf <div id="products">
            </div>

        <input type="hidden" name="metodo_pago" value="tarjeta">

        <button type="submit" id="btn-enviar">Finalizar Compra</button>
    </form>
</div>

<script>
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    let divProducts = document.getElementById('products');
    let btnEnviar = document.getElementById('btn-enviar');

    if (carrito.length === 0) {
        divProducts.innerHTML = "<p>El carrito está vacío</p>";
        btnEnviar.disabled = true;
    } else {
        // Usamos index para crear la estructura items[0][id], items[1][id], etc.
        carrito.forEach((product, index) => {
            // Parte visual para el usuario
            divProducts.innerHTML += `
                <div style="border-bottom: 1px solid #ccc; margin-bottom: 10px;">
                    <p>
                        <strong>${product.name}</strong> <br>
                        Cantidad: ${product.cantidad} | Subtotal: $${(product.cantidad * product.price).toFixed(2)}
                    </p>
                    
                    <input type='hidden' name='items[${index}][id]' value='${product.id}'>
                    <input type='hidden' name='items[${index}][precio]' value='${product.price}'>
                    <input type='hidden' name='items[${index}][cantidad]' value='${product.cantidad}'>
                </div>
            `;
        });
    }
</script>