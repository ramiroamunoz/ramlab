<?php $n = (int) $p['group_size']; $s = (int) $p['read_seconds']; ?>
<p>Formará parte de una <strong>cadena de <?= $n ?> personas</strong>. La primera lee un mensaje breve y lo escribe de memoria; la segunda lee solo lo que escribió la primera, y así sucesivamente.</p>
<ol>
  <li>Cuando llegue su turno, lea el mensaje con atención. Tiene hasta <?= $s ?> segundos.</li>
  <li>Al terminar la lectura, el mensaje desaparece. Escriba con sus palabras todo lo que recuerde, para que la siguiente persona pueda contarlo igual.</li>
  <li>Mientras no sea su turno, espere. Al final verá cómo cambió el mensaje a lo largo de la cadena.</li>
</ol>
<p class="small muted">No copie ni tome notas mientras lee: el ejercicio estudia la memoria y la transmisión.</p>
