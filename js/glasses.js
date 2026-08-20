// ===============================
// CATALOGO.JS
// Buscador y filtros de productos
// ===============================

// Obtener elementos
const buscador = document.getElementById("buscarProducto");
const categoria = document.getElementById("filtroCategoria");
const precio = document.getElementById("filtroPrecio");

// Obtener todos los productos
const productos = document.querySelectorAll(".producto");

// Función para filtrar productos
function filtrarProductos() {

    const texto = buscador.value.toLowerCase();
    const cat = categoria.value;
    const precioMax = precio.value;

    productos.forEach(producto => {

        const nombre = producto.dataset.nombre.toLowerCase();
        const categoriaProducto = producto.dataset.categoria;
        const precioProducto = parseInt(producto.dataset.precio);

        let mostrar = true;

        // Buscar por nombre
        if (!nombre.includes(texto)) {
            mostrar = false;
        }

        // Filtrar por categoría
        if (cat !== "" && categoriaProducto !== cat) {
            mostrar = false;
        }

        // Filtrar por precio
        if (precioMax !== "" && precioProducto > parseInt(precioMax)) {
            mostrar = false;
        }

        // Mostrar u ocultar producto
        if (mostrar) {
            producto.style.display = "block";
        } else {
            producto.style.display = "none";
        }

    });

}

// Eventos
buscador.addEventListener("keyup", filtrarProductos);

categoria.addEventListener("change", filtrarProductos);

precio.addEventListener("change", filtrarProductos);

// ===============================
// AGREGAR PRODUCTO AL CARRITO
// ===============================

const botonesCarrito = document.querySelectorAll(".agregar-carrito");

botonesCarrito.forEach(boton => {

    boton.addEventListener("click", function () {

        const idProducto = this.dataset.id;

        const datos = new FormData();

        datos.append("id_producto", idProducto);

        fetch("Controllers/carrito.php", {
            method: "POST",
            body: datos
        })

        .then(respuesta => respuesta.json())

        .then(data => {

            if (data.success) {

                alert(data.mensaje);

            } else {

                alert(data.mensaje);

            }

        })

        .catch(error => {

            console.error("Error:", error);

            alert("Ocurrió un error al agregar el producto al carrito.");

        });

    });

});