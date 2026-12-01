<?php

// Catalogo original de MJA FILMS. No requiere base de datos.
return array (
  'generos' => 
  array (
    0 => 
    array (
      'slug' => 'accion',
      'nombre' => 'Acción',
    ),
    1 => 
    array (
      'slug' => 'aventura',
      'nombre' => 'Aventura',
    ),
    2 => 
    array (
      'slug' => 'drama',
      'nombre' => 'Drama',
    ),
    3 => 
    array (
      'slug' => 'ciencia-ficcion',
      'nombre' => 'Ciencia ficción',
    ),
    4 => 
    array (
      'slug' => 'comedia',
      'nombre' => 'Comedia',
    ),
    5 => 
    array (
      'slug' => 'thriller',
      'nombre' => 'Thriller',
    ),
  ),
  'peliculas' => 
  array (
    0 => 
    array (
      'id' => 1,
      'slug' => 'mas-alla-del-horizonte',
      'titulo' => 'Más allá del horizonte',
      'genero' => 'aventura',
      'anio' => 2024,
      'valoracion' => 8.6,
      'duracion' => 128,
      'director' => 'Lucía Navarro',
      'reparto' => 
      array (
        0 => 'Daniel Ortega',
        1 => 'Marta Ibáñez',
        2 => 'Hugo Serrano',
      ),
      'sinopsis' => 'Una cartógrafa recibe un mapa incompleto de su abuelo y emprende un viaje hacia una costa que no aparece en ningún registro. Cada kilómetro la acerca a la verdad sobre su familia.',
      'eslogan' => 'UNA AVENTURA ÉPICA',
      'titulo_poster' => 'MÁS|ALLÁ',
      'lema' => 'DEL HORIZONTE',
      'estilo' => 'horizonte',
      'poster_url' => NULL,
      'destacada' => true,
    ),
    1 => 
    array (
      'id' => 2,
      'slug' => 'ultima-llamada',
      'titulo' => 'Última llamada',
      'genero' => 'thriller',
      'anio' => 2023,
      'valoracion' => 9.1,
      'duracion' => 104,
      'director' => 'Andrés Molina',
      'reparto' => 
      array (
        0 => 'Elena Ruiz',
        1 => 'Tomás Vidal',
        2 => 'Clara Montes',
      ),
      'sinopsis' => 'Una operadora de emergencias recibe una llamada de alguien que asegura estar atrapado dentro del propio edificio. Tiene 90 minutos para encontrarlo antes de que se corte la línea.',
      'eslogan' => 'EL TIEMPO NO ESPERA',
      'titulo_poster' => 'ÚLTIMA|LLAMADA',
      'lema' => 'CADA SEGUNDO CUENTA',
      'estilo' => 'anillos',
      'poster_url' => NULL,
      'destacada' => true,
    ),
    2 => 
    array (
      'id' => 3,
      'slug' => 'orbita',
      'titulo' => 'Órbita',
      'genero' => 'ciencia-ficcion',
      'anio' => 2025,
      'valoracion' => 8.9,
      'duracion' => 141,
      'director' => 'Irene Campos',
      'reparto' => 
      array (
        0 => 'Pablo Rey',
        1 => 'Nadia Ferrer',
        2 => 'Jon Arrieta',
      ),
      'sinopsis' => 'La tripulación de una estación espacial detecta una señal que se repite cada 47 minutos. Cuando consiguen descifrarla, descubren que viene de su propia nave… dentro de diez años.',
      'eslogan' => 'EN ALGÚN LUGAR DEL UNIVERSO',
      'titulo_poster' => 'ÓRBITA',
      'lema' => 'NO ESTAMOS SOLOS',
      'estilo' => 'orbita',
      'poster_url' => NULL,
      'destacada' => true,
    ),
    3 => 
    array (
      'id' => 4,
      'slug' => 'dias-de-luz',
      'titulo' => 'Días de luz',
      'genero' => 'drama',
      'anio' => 2022,
      'valoracion' => 8.4,
      'duracion' => 117,
      'director' => 'Sergio Llorente',
      'reparto' => 
      array (
        0 => 'Ana Beltrán',
        1 => 'Mario Castillo',
        2 => 'Rosa Delgado',
      ),
      'sinopsis' => 'Tras años sin hablarse, tres hermanos vuelven al pueblo donde crecieron para vender la casa familiar. Un verano bastará para remover todo lo que dejaron sin decir.',
      'eslogan' => 'UNA HISTORIA QUE INSPIRA',
      'titulo_poster' => 'DÍAS|DE LUZ',
      'lema' => 'MAÑANA SERÁ OTRO DÍA',
      'estilo' => 'amanecer',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    4 => 
    array (
      'id' => 5,
      'slug' => 'codigo-cero',
      'titulo' => 'Código cero',
      'genero' => 'accion',
      'anio' => 2026,
      'valoracion' => 8.7,
      'duracion' => 112,
      'director' => 'Raúl Esteban',
      'reparto' => 
      array (
        0 => 'Víctor Lara',
        1 => 'Sofía Prieto',
        2 => 'Iker Gil',
      ),
      'sinopsis' => 'Un exagente de seguridad tiene una noche para impedir que un apagón total paralice la ciudad. El problema: todas las pruebas apuntan a que el responsable es él.',
      'eslogan' => 'NO HAY SEGUNDAS OPORTUNIDADES',
      'titulo_poster' => 'CÓDIGO|CERO',
      'lema' => 'TODO EMPIEZA AHORA',
      'estilo' => 'impacto',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    5 => 
    array (
      'id' => 6,
      'slug' => 'un-verano-contigo',
      'titulo' => 'Un verano contigo',
      'genero' => 'comedia',
      'anio' => 2021,
      'valoracion' => 7.8,
      'duracion' => 98,
      'director' => 'Paula Herrero',
      'reparto' => 
      array (
        0 => 'Lucas Moreno',
        1 => 'Carla Vega',
        2 => 'Alba Romero',
      ),
      'sinopsis' => 'Dos desconocidos alquilan por error la misma casa de playa para todo el verano. Ninguno piensa ceder, y la convivencia se convierte en una guerra muy divertida.',
      'eslogan' => 'UN VIAJE IMPREVISTO',
      'titulo_poster' => 'UN VERANO|CONTIGO',
      'lema' => 'LO MEJOR ESTÁ POR LLEGAR',
      'estilo' => 'verano',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    6 => 
    array (
      'id' => 7,
      'slug' => 'ecos-del-futuro',
      'titulo' => 'Ecos del futuro',
      'genero' => 'ciencia-ficcion',
      'anio' => 2018,
      'valoracion' => 9,
      'duracion' => 133,
      'director' => 'Irene Campos',
      'reparto' => 
      array (
        0 => 'Nadia Ferrer',
        1 => 'Óscar Peña',
        2 => 'Julia Sanz',
      ),
      'sinopsis' => 'Una científica construye una radio capaz de captar emisiones del año 2080. Lo que escucha la obliga a tomar una decisión que cambiará el destino de millones de personas.',
      'eslogan' => 'EL MAÑANA YA ESTÁ AQUÍ',
      'titulo_poster' => 'ECOS|DEL FUTURO',
      'lema' => 'TODO TIENE UN ORIGEN',
      'estilo' => 'ecos',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    7 => 
    array (
      'id' => 8,
      'slug' => 'la-ultima-frontera',
      'titulo' => 'La última frontera',
      'genero' => 'aventura',
      'anio' => 2015,
      'valoracion' => 8.2,
      'duracion' => 125,
      'director' => 'Lucía Navarro',
      'reparto' => 
      array (
        0 => 'Hugo Serrano',
        1 => 'Inés Calvo',
        2 => 'Diego Fuentes',
      ),
      'sinopsis' => 'Una expedición al último glaciar sin explorar se queda incomunicada. Para volver a casa tendrán que confiar en el único miembro del equipo que nadie quería llevar.',
      'eslogan' => 'MÁS ALLÁ DE LO CONOCIDO',
      'titulo_poster' => 'LA ÚLTIMA|FRONTERA',
      'lema' => 'ATRÉVETE A IR MÁS LEJOS',
      'estilo' => 'frontera',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    8 => 
    array (
      'id' => 9,
      'slug' => 'sombras-en-la-niebla',
      'titulo' => 'Sombras en la niebla',
      'genero' => 'thriller',
      'anio' => 2007,
      'valoracion' => 8,
      'duracion' => 109,
      'director' => 'Andrés Molina',
      'reparto' => 
      array (
        0 => 'Clara Montes',
        1 => 'Ramón Ferrer',
        2 => 'Lola Gutiérrez',
      ),
      'sinopsis' => 'En un pueblo costero envuelto en niebla, un inspector recién llegado investiga una desaparición que todos los vecinos parecen querer olvidar.',
      'eslogan' => 'NADIE DICE LA VERDAD',
      'titulo_poster' => 'SOMBRAS|EN LA NIEBLA',
      'lema' => 'EL PASADO VUELVE',
      'estilo' => 'noir',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    9 => 
    array (
      'id' => 10,
      'slug' => 'asalto-en-neon',
      'titulo' => 'Asalto en Neón',
      'genero' => 'accion',
      'anio' => 2012,
      'valoracion' => 7.6,
      'duracion' => 101,
      'director' => 'Raúl Esteban',
      'reparto' => 
      array (
        0 => 'Sofía Prieto',
        1 => 'Marcos León',
        2 => 'Eva Domínguez',
      ),
      'sinopsis' => 'Una banda de ladrones planea el golpe perfecto en el casino más vigilado de la ciudad. Pero alguien dentro del equipo trabaja para el otro bando.',
      'eslogan' => 'UNA NOCHE. UN GOLPE.',
      'titulo_poster' => 'ASALTO|EN NEÓN',
      'lema' => 'LA CIUDAD NUNCA DUERME',
      'estilo' => 'neon',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    10 => 
    array (
      'id' => 11,
      'slug' => 'mi-familia-y-otros-desastres',
      'titulo' => 'Mi familia y otros desastres',
      'genero' => 'comedia',
      'anio' => 2004,
      'valoracion' => 7.3,
      'duracion' => 95,
      'director' => 'Paula Herrero',
      'reparto' => 
      array (
        0 => 'Alba Romero',
        1 => 'Félix Ramos',
        2 => 'Pilar Ortiz',
      ),
      'sinopsis' => 'Organizar la boda de su hermana parecía fácil hasta que toda la familia decidió ayudar. Un fin de semana, cuarenta invitados y ningún plan que salga bien.',
      'eslogan' => 'QUÉ PODRÍA SALIR MAL',
      'titulo_poster' => 'MI FAMILIA|Y OTROS DESASTRES',
      'lema' => 'UNA BODA INOLVIDABLE',
      'estilo' => 'risa',
      'poster_url' => NULL,
      'destacada' => false,
    ),
    11 => 
    array (
      'id' => 12,
      'slug' => 'cartas-de-invierno',
      'titulo' => 'Cartas de invierno',
      'genero' => 'drama',
      'anio' => 1997,
      'valoracion' => 8.8,
      'duracion' => 122,
      'director' => 'Sergio Llorente',
      'reparto' => 
      array (
        0 => 'Rosa Delgado',
        1 => 'Alberto Cano',
        2 => 'Teresa Mora',
      ),
      'sinopsis' => 'Un cartero jubilado encuentra una caja de cartas que nunca llegaron a su destino. Decide entregarlas, una a una, cuarenta años después.',
      'eslogan' => 'PALABRAS QUE ESPERARON',
      'titulo_poster' => 'CARTAS|DE INVIERNO',
      'lema' => 'NUNCA ES TARDE',
      'estilo' => 'invierno',
      'poster_url' => NULL,
      'destacada' => false,
    ),
  ),
);
