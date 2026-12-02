

function handleMessage(event) {
    // Verificar el origen del mensaje para mayor seguridad
    if (event.origin !== window.location.origin) {
        return;
    }

    // Obtener los datos del mensaje
    const data = event.data;

    // Convertir el JSON a un array de objetos
    const dataArray = JSON.parse(data);

    // Trabajar con el array de objetos
    console.log(dataArray);
    document.getElementById('output').textContent = JSON.stringify(dataArray, null, 2);

    table =`
    <table> 
      <thead>
        <tr>
            <th>Organización</th>
            <th>Oficina</th>
            <th>Codigo</th>
            <th>Nombres</th>
            <th>Razón comercial</th>
            <th>Clase</th>

        </tr>
      </thead>`;
    dataArray.forEach(element => {
        
    });

}

// Escuchar el evento message para recibir datos
window.addEventListener('message', handleMessage, false);