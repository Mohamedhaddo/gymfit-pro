    </main>

    <?php
    // Monto la fecha y la hora en español para el pie, con el mismo formato que en el prototipo
    // (por ejemplo "sábado 17 de octubre de 2026, 12:30 h").
    // date() me da los números y yo los cambio por los nombres con estos dos arrays.
    // date('w') devuelve el día de la semana de 0 (domingo) a 6 (sábado), y date('n') el mes de 1 a 12,
    // por eso al mes le resto 1, porque los arrays empiezan en la posición 0.
    // Las letras que acepta date() están todas en https://www.php.net/manual/es/function.date.php
    $diasSemana = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
              'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    $fechaPie = $diasSemana[date('w')] . ' ' . date('j') . ' de ' . $meses[date('n') - 1]
              . ' de ' . date('Y') . ', ' . date('H:i') . ' h';
    ?>

    <!-- Pie común de todas las páginas, se cierra aquí lo que abrí en la cabecera -->
    <footer class="pie">
        <p>GymFit Pro</p>
        <p class="reloj" id="reloj"><?php echo $fechaPie; ?></p>
    </footer>
</body>
</html>
