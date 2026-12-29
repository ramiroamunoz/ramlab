<p>Esta es una tarea de <strong>percepción visual</strong>. En cada uno de los <?= (int) $p['trials'] ?> ensayos verá una línea de referencia y tres líneas numeradas. Debe indicar cuál de las tres tiene <strong>la misma longitud</strong> que la de referencia.</p>
<?php if ($p['condition'] !== 'alone'): ?>
<p>Según el grupo que le toque, antes de responder podrá ver las respuestas que dieron otros integrantes en el mismo ensayo. Usted responderá en último lugar.</p>
<?php endif; ?>
<ul>
  <li>Responda con atención y según lo que ve.</li>
  <li>No hay límite estricto de tiempo para cada ensayo.</li>
  <li>Al final recibirá una explicación sobre el objetivo del experimento.</li>
</ul>
