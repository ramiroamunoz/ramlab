<?php if ($p['task_246']): ?>
<h3>Primera parte: descubrir una regla</h3>
<p>Tengo en mente una regla que se aplica a series de tres números. La serie <strong>2 – 4 – 6</strong> cumple la regla. Su tarea es descubrirla.</p>
<ul>
  <li>Para averiguarla, escriba series de tres números enteros. Después de cada una le diré si cumple o no la regla.</li>
  <li>Puede probar hasta <?= (int) $p['max_tests'] ?> series. Cuando crea que conoce la regla, anúnciela eligiéndola de una lista. Solo tiene un intento.</li>
</ul>
<?php endif; ?>
<?php if ($p['task_selection']): ?>
<h3><?= $p['task_246'] ? 'Segunda parte' : 'La tarea' ?>: comprobar una regla</h3>
<p>Verá cuatro tarjetas. Cada una tiene una letra de un lado y un número del otro. Deberá decidir qué tarjetas es necesario dar vuelta para saber si se cumple una regla.</p>
<?php endif; ?>
<p class="small muted">No hay límite de tiempo especial para pensar: responda con cuidado.</p>
