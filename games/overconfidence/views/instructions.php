<p>Esta actividad es individual y no tiene respuestas «buenas» o «malas» en cuanto a su confianza: interesa saber qué tan bien conoce usted los límites de su propio conocimiento.</p>
<?php if (!empty($p['intervals'])): ?>
<h3>Parte 1. Intervalos del 90 %</h3>
<p>Verá diez preguntas cuya respuesta es un número. En lugar de dar un solo número, escriba un <strong>límite inferior y un límite superior</strong> de modo que tenga un 90 % de seguridad de que el valor verdadero está entre ambos. Si está bien calibrado, alrededor de nueve de sus diez intervalos deberían contener el valor verdadero.</p>
<?php endif; ?>
<?php if (!empty($p['quiz'])): ?>
<h3>Parte <?= !empty($p['intervals']) ? '2' : '1' ?>. Cuestionario y estimaciones</h3>
<p>Responderá diez preguntas de cuatro opciones. Después, antes de conocer su resultado, estimará cuántas respondió bien y cuántas respondió bien, en promedio, el resto de los participantes.</p>
<?php endif; ?>
<p>No consulte fuentes externas: lo que se mide es su juicio, no su capacidad de búsqueda.</p>
