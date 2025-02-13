<?php

		$inscripciones = array('69123','69124','69126','69127','69129','69130','69131','69133','69134','69135','69136','69137','69138','69139','69141','69142','69143','69144','69145','69146','69147','69148','69149');

		$semilla = '1234567';

		mt_srand($semilla);

		$aleatorios = array();
		$sorteados  = array();

		foreach ($inscripciones as $inscripcion)
		{
		    do
		    {
				$numero = mt_rand(1,2000000);
		    }
		    while (in_array($numero, $aleatorios));

		    array_push($aleatorios, $numero);

		    $sorteados[$numero] = $inscripcion;
		}

	    ksort($sorteados);

	    echo '<table border="1"><tr><th>POSICION</th><th>INSCRIPCION</th></tr>';
		$posicion = 0;
		foreach ($sorteados as $sorteado)
		{
			$posicion++;
			echo '<tr><td>'.$posicion. '</td><td>'.$sorteado.'</td></tr>';
		}
		echo '</table>';
