<?php $n = (int) $p['group_size']; $m = (int) round((int) $p['discuss_seconds'] / 60); ?>
<p>Va a leer cuatro situaciones en las que una persona debe elegir entre una opción <strong>segura</strong> y otra <strong>más atractiva pero arriesgada</strong>. En cada una, indique la probabilidad mínima de éxito que exigiría para recomendarle la opción arriesgada.</p>
<ol>
  <li>Primero responde solo.</li>
  <li>Luego conversa por chat con su grupo de <?= $n ?> personas sobre las cuatro situaciones (hasta <?= $m ?> minuto<?= $m === 1 ? '' : 's' ?>). No hace falta llegar a un acuerdo.</li>
  <li>Al final vuelve a responder solo. Puede mantener o cambiar sus respuestas.</li>
</ol>
<p class="small muted">En el chat cada persona aparece con una letra. No escriba su nombre ni datos personales. No hay respuestas correctas.</p>
