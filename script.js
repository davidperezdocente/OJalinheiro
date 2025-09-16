async function cargarDatos() {
  try {
    const respuesta = await fetch("archivo.php"); // esperamos la respuesta
    const datos = await respuesta.json();         // convertimos a JSON
    console.log("Datos recibidos:", datos);
    // Aquí también podemos trabajar con los datos
  } catch (error) {
    console.error("Error en la petición:", error);
  }
}

cargarDatos();
