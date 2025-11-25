<!DOCTYPE html>
    <head>
        <title>Lista de Tareas</title>        
    </head>
    <body>
        <h1>Mis Tareas</h1>
        <ul>
            <?php foreach ($tareas as $t): ?>
                <li>
                    <?= $t['descripcion'] ?>
                    <?= $t['completada'] ? "(✔)" : "<a href='index.php?action=completar&id=".$t['idtareas']."'>Completar</a>" ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="POST" action="index.php?action=agregar">
            <input type="text" name="descripcion" placeholder="Nueva Tarea" required>
            <button type="submit">Agregar</button>
        </form>
    </body>
</html>