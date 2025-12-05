<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Paraescolares CBTa 162</title>
  <link rel="icon" href="images/icono.ico" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #8c8c8c;
      margin: 0;
      font-family: Arial, sans-serif;
      color: #fff;
    }
    .sidebar {
      background-color: #4ab829dc;
      height: 100vh;
      padding-top: 20px;
    }
    .sidebar h4 {
      color: white;
      font-weight: bold;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      font-size: 16px;
      transition: background 0.3s;
    }
    .sidebar a:hover {
      background-color: #200553be;
      border-radius: 5px;
    }
    .sidebar-scroll {
      overflow-y: auto;
      height: 100vh;
    }
    .content {
      padding: 30px;
      background: url('images/fondo 2.jpg') no-repeat center center;
      background-size: cover;
      min-height: 100vh;
    }
    .title-box {
      background-color: #4bb82965;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      text-align: center;
      margin-bottom: 30px;
    }
    .title-box h1 {
      font-size: 28px;
      margin-bottom: 10px;
      font-weight: bold;
    }
    .card {
      background-color: #12c9c042;
      border: none;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }
    .card .card-title {
      color: #000000ff;
      font-weight: bold;
    }
    .card .card-text {
      color: #f5f5f5;
      font-family: 'Roboto', Arial, sans-serif;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /* 🔄 Forzar orientación horizontal en móviles */
    @media screen and (orientation: portrait) {
      body::before {
        content: "Por favor gira tu dispositivo a horizontal para una mejor experiencia 📱↔️";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: #000000ee;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        text-align: center;
        z-index: 9999;
      }
    }
    @media screen and (orientation: landscape) {
      body::before {
        content: none;
      }
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-3 sidebar sidebar-scroll">
      <h4>Menú Principal</h4>
      <a href="ajedrez/index.php">Ajedrez</a>
      <a href="artesanias/index.php">Artesanías</a>
      <a href="atletismo/index.php">Atletismo</a>
      <a href="banda_reglamentaria/index.php">Banda Reglamentaria</a>
      <a href="banda_monumental/index.php">Banda Monumental</a>
      <a href="basquetbol_femenil/index.php">Básquetbol Femenil</a>
      <a href="basquetbol_varonil/index.php">Básquetbol Varonil</a>
      <a href="banderolas/index.php">Banderolas</a>
      <a href="bastoneras/index.php">Bastoneras</a>
      <a href="boxeo/index.php">Box</a>
      <a href="danza/index.php">Danza</a>
      <a href="dancelatino/index.php">Dance Latino</a>
      <a href="dibujo/index.php">Dibujo</a>
      <a href="futbol_femenil/index.php">Fútbol Femenil</a>
      <a href="futbol_varonil/index.php">Fútbol Varonil</a>
      <a href="idiomas/index.php">Idiomas</a>
      <a href="mariachi/index.php">Mariachi</a>
      <a href="manualidades/index.php">Manualidades</a>
      <a href="panderos/index.php">Panderos</a>
      <a href="robotica/index.php">Robótica</a>
      <a href="rondalla/index.php">Rondalla</a>
      <a href="suertes_charras/index.php">Suertes Charras</a>
      <a href="taekwondo/index.php">Taekwondo</a>
      <a href="volibol_femenil/index.php">Voleibol Femenil</a>
      <a href="volibol_varonil/index.php">Voleibol Varonil</a>
      <a href="perfil_admin.php">Ajustes</a>
    </div>

    <!-- Contenido -->
    <div class="col-md-9 content">
      <div class="title-box">
        <h1>Sistema de actividades extraescolares CBTa 162</h1>
        <p>¡Bienvenido! Selecciona un paraescolar del menú o explora la información de cada uno.</p>
      </div>

      <!-- Barra de búsqueda -->
      <form id="searchForm" class="mb-3">
        <div class="input-group shadow-sm">
          <input type="text" id="searchInput" class="form-control" placeholder="Buscar club...">
          <button class="btn btn-success" type="submit">Buscar</button>
        </div>
      </form>

      <!-- Resultados de búsqueda -->
      <div id="searchResult"></div>

      <!-- Tarjetas dinámicas -->
      <div class="row g-4" id="cardContainer"></div>
    </div>

  </div>
</div>

<script>
const cards = [
  {title:"Rondalla", text:"Grupo musical que interpreta canciones con guitarras, fomentando el arte y la cultura.", link:"rondalla/index.php"},
  {title:"Fútbol Varonil", text:"Entrenamiento físico y táctico para el deporte más popular del mundo.", link:"futbol_varonil/index.php"},
  {title:"Ajedrez", text:"Desarrollo del pensamiento lógico, estrategia y concentración a través del ajedrez.", link:"ajedrez/index.php"},
  {title:"Básquetbol Femenil", text:"Practica de dribles, tiros y trabajo en equipo para conpetencias escolares o regionales.", link:"basquetbol_femenil/index.php"},
  {title:"Artesanías", text:"Fomento de la creatividad y habilidades manuales mediante diversas técnicas artesanales.", link:"artesanias/index.php"},
  {title:"Panderos", text:"Aprendizaje y práctica del uso del pandero en actividades culturales y festivas.", link:"panderos/index.php"},
  {title:"Box", text:"Entrenamiento físico y técnico en el deporte del boxeo, promoviendo la disciplina y el autocontrol.", link:"boxeo/index.php"},
  {title:"Manualidades", text:"Desarrollo de habilidades creativas y artísticas a través de la creación de objetos manuales.", link:"manualidades/index.php"},
  {title:"Voleibol Femenil", text:"Entrenamiento en saques, bloqueos y remates, fomentando cordinación y buena condición fisica.", link:"volibol_femenil/index.php"},
  {title:"Banda Reglamentaria", text:"Interpretación musical con instrumentos de viento y percución en ceremonias y desfiles.", link:"banda_reglamentaria/index.php"},
  {title:"Atletismo", text:"Entrenamiento en diversas disciplinas atléticas para mejorar la condición física y el rendimiento.", link:"atletismo/index.php"},
  {title:"Taekwondo", text:"Práctica del arte marcial coreano, promoviendo la disciplina, el respeto y la defensa personal.", link:"taekwondo/index.php"},
  {title:"Dibujo", text:"Desarrollo de la creatividad con tecnicas artisticas, uso de materiales y expreciones graficas.", link:"dibujo/index.php"},
  {title:"Danza", text:"Coreografias variadas que incluyen estilos folcloricos, modernos, artisticos en presentaciones escolares.", link:"danza/index.php"},
  {title:"Robótica", text:"Diseño, programación y construcción de robots para competencias academicas e inovación tecnologica.", link:"robotica/index.php"},
  {title:"Bastoneras", text:"Participación en desfiles escolares con rutinas coreograficas usando bastones, ritmo y cordinación.", link:"bastoneras/index.php"},
  {title:"Mariachi", text:"Conjunto tradiciónal mexicano con violines, trompetas y guitarras que interpreta musica tradicional.", link:"mariachi/index.php"},
  {title:"Suertes Charras", text:"Practica de un deporte nacional, incluyendo  floreo de soga y tradiciones charras mexicanas.", link:"suertes_charras/index.php"},
  {title:"Dance latino", text:"Baile con distintos ritmos tropicales o modernos como salsa, bachata, merengue y cumbia en grupo.", link:"dancelatino/index.php"},
  {title:"Voleibol Varonil", text:"Entrenamiento en saques, bloqueos y remates, fomentando cordinación y buena condición fisica.", link:"volibol_varonil/index.php"},
  {title:"Banda monumental", text:"Interpretación musical con instrumentos de viento y percución en ceremonias y desfiles.", link:"banda_monumental/index.php"},
  {title:"Idiomas", text:"Aprendizaje de lenguas extranjeras, mejorando la comunicación, oportunidades Academicas y laborales.", link:"idiomas/index.php"},
  {title:"Fútbol Femenil", text:"Entrenamiento físico y táctico para uno de los deportes más populares de todo el mundo.", link:"futbol_femenil/index.php"},
  {title:"Básquetbol Varonil", text:"Practica de dribles, tiros y trabajo en equipo para conpetencias escolares o regionales.", link:"basquetbol_varonil/index.php"},
  {title:"Banderolas", text:"Participación en desfiles escolares con rutinas coreograficas usando bastones, ritmo y cordinación.", link:"banderolas/index.php"}
];

const container = document.getElementById("cardContainer");
let interval;

// 🔤 Función para normalizar texto (quita acentos y pone en minúsculas)
function normalizeText(text) {
  return text
    .normalize("NFD") // separa letras de sus acentos
    .replace(/[\u0300-\u036f]/g, "") // elimina los acentos
    .toLowerCase(); // convierte todo a minúsculas
}

function showRandomCards() {
  container.innerHTML = "";
  const shuffled = [...cards].sort(() => 0.5 - Math.random());
  shuffled.slice(0,3).forEach(card => {
    container.innerHTML += `
      <div class="col-md-4">
        <a href="${card.link}" class="text-decoration-none">
          <div class="card p-3">
            <h5 class="card-title">${card.title}</h5>
            <p class="card-text">${card.text}</p>
          </div>
        </a>
      </div>`;
  });
}

function startRotation() {
  showRandomCards();
  interval = setInterval(showRandomCards, 3000);
}

document.getElementById("searchForm").addEventListener("submit", function(e){
  e.preventDefault();
  const query = normalizeText(document.getElementById("searchInput").value.trim());
  const resultDiv = document.getElementById("searchResult");

  // Buscar ignorando acentos y mayúsculas/minúsculas
  const result = cards.find(c => normalizeText(c.title).includes(query));

  if(query && result){
    clearInterval(interval);
    container.innerHTML = "";
    resultDiv.innerHTML = `
      <div class="card p-3 mt-3">
        <a href="${result.link}" class="text-decoration-none">
          <h5 class="card-title">${result.title}</h5>
          <p class="card-text">${result.text}</p>
        </a>
      </div>`;
  } else if(query){
    resultDiv.innerHTML = `<div class="alert alert-warning mt-3">No se encontró el club "${query}".</div>`;
  } else {
    resultDiv.innerHTML = "";
    startRotation();
  }
});

startRotation();
</script>


startRotation();
</script>

</body>
</html>
