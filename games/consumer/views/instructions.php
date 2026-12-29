<?php
$txt = [
    'beer' => 'Va a leer una situación breve y decir cuánto estaría dispuesto a pagar por un producto.',
    'discount_frame' => 'Va a ver dos ofertas en tiendas y calificar qué tan atractiva le parece cada una.',
    'psych_pricing' => 'Va a ver un producto con su precio y responder dos preguntas sobre él.',
    'bundle' => 'Va a ver la descripción de un producto en liquidación y decir cuánto pagaría por él.',
    'portfolio' => 'Va a decidir cómo repartir sus ahorros para la jubilación entre los fondos que le ofrecen.',
    'mental_accounting' => 'Va a leer dos situaciones breves de compra y decidir qué haría en cada una.',
][$p['scenario']] ?? '';
?>
<p><?= e($txt) ?> Imagine que la situación le ocurre a usted y responda lo que realmente haría.</p>
<ul>
  <li>No hay respuestas correctas ni incorrectas.</li>
  <li>Los productos y las tiendas son ficticios. Los montos están en <?= e($p['currency'] ?: 'Bs') ?>.</li>
</ul>
<p class="small muted">Sus respuestas son anónimas. Al final, el docente explicará el propósito del ejercicio.</p>
