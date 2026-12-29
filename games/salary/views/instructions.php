<?php $m = (int) $p['minutes']; $f = $p['first']; $st = (int) $p['step']; ?>
<p>Usted negociará un <strong>sueldo mensual</strong> con otra persona: una de las dos representa a una <strong>empleadora</strong> y la otra es un <strong>candidato</strong> al puesto. Se le informará su papel.</p>
<ul>
  <li>Cada parte conoce solo su propio límite: el candidato, el sueldo mínimo que aceptaría; la empleadora, el máximo que puede pagar. No conoce el límite de la otra parte.</li>
  <li>Pueden conversar por chat y hacer <strong>ofertas formales</strong> (hasta <?= (int) $p['max_offers'] ?> en total). El acuerdo se cierra cuando una parte <strong>acepta</strong> la última oferta formal de la otra.</li>
  <li>Su pago es el excedente que obtenga: el candidato gana 1 punto por cada <?= $st ?> por encima de su mínimo; la empleadora, 1 punto por cada <?= $st ?> por debajo de su máximo. Sin acuerdo, ambas partes reciben 0.</li>
  <li>Tienen <strong><?= $m ?> minutos</strong>.<?php if ($f === 'employer'): ?> La primera oferta formal debe hacerla la empleadora.<?php elseif ($f === 'candidate'): ?> La primera oferta formal debe hacerla el candidato.<?php elseif ($f === 'random'): ?> Se le indicará qué parte debe hacer la primera oferta formal.<?php endif; ?></li>
</ul>
<p class="small muted">En el chat cada persona aparece con una letra. Lo que se dice en el chat no obliga: solo cuentan las ofertas formales. No escriba su nombre ni datos personales.</p>
