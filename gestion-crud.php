<?php
/**
 * Mini-Sistema CRUD para WordPress
 * Acceso: http://localhost:8080/gestion-crud.php
 */

// 1. Cargar el entorno de WordPress
require_once('wp-load.php');

// Verificar si el usuario tiene permisos (opcional, pero recomendado)
if ( !current_user_can('manage_options') ) {
    // Si no está logueado como admin, podrías bloquearlo, 
    // pero para esta prueba local lo dejaremos abierto.
}

$mensaje = "";

// --- LÓGICA DE PROCESAMIENTO (C, U, D) ---

// CREATE: Crear nueva entrada
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    $nuevo_post = array(
        'post_title'   => sanitize_text_field($_POST['titulo']),
        'post_content' => sanitize_textarea_field($_POST['contenido']),
        'post_status'  => 'publish',
        'post_author'  => 1,
        'post_type'    => 'post'
    );
    $post_id = wp_insert_post($nuevo_post);
    if ($post_id) {
        $mensaje = "<div style='color:green;'>✅ Entrada creada con éxito (ID: $post_id)</div>";
    }
}

// DELETE: Borrar entrada
if (isset($_GET['delete_id'])) {
    $id_a_borrar = intval($_GET['delete_id']);
    if (wp_delete_post($id_a_borrar, true)) {
        $mensaje = "<div style='color:red;'>🗑️ Entrada $id_a_borrar eliminada.</div>";
    }
}

// --- INTERFAZ (R - Read) ---
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD WordPress - Panel de Control</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; line-height: 1.6; background: #f0f2f5; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #23282d; }
        form { margin-bottom: 30px; padding: 15px; border: 1px solid #ddd; border-radius: 4px; }
        input, textarea { width: 100%; padding: 10px; margin: 5px 0 15px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #0073aa; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
        button:hover { background: #005177; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background-color: #f9f9f9; }
        .btn-delete { color: #a00; text-decoration: none; font-size: 0.9em; }
        .btn-view { color: #0073aa; text-decoration: none; font-size: 0.9em; margin-right: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h1>🚀 CRUD de Entradas WordPress</h1>
    <p>Gestiona el contenido de tu aplicación de forma programática.</p>
    
    <?php echo $mensaje; ?>

    <!-- FORMULARIO PARA CREAR -->
    <form method="POST">
        <input type="hidden" name="action" value="create">
        <h3>Crear Nueva Publicación</h3>
        <label>Título:</label>
        <input type="text" name="titulo" placeholder="Ej: Mi primera entrada desde el CRUD" required>
        <label>Contenido:</label>
        <textarea name="contenido" rows="4" placeholder="Escribe algo interesante aquí..." required></textarea>
        <button type="submit">Publicar ahora</button>
    </form>

    <!-- TABLA PARA LEER Y BORRAR -->
    <h3>Listado de Publicaciones (Read / Delete)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $args = array('post_type' => 'post', 'posts_per_page' => 10);
            $query = new WP_Query($args);
            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post(); ?>
                    <tr>
                        <td><?php the_ID(); ?></td>
                        <td><strong><?php the_title(); ?></strong></td>
                        <td><?php echo get_post_status(); ?></td>
                        <td>
                            <a href="<?php the_permalink(); ?>" class="btn-view" target="_blank">Ver</a>
                            <a href="?delete_id=<?php the_ID(); ?>" class="btn-delete" onclick="return confirm('¿Estás seguro de borrar esto?')">Borrar</a>
                        </td>
                    </tr>
                <?php endwhile;
                wp_reset_postdata();
            else :
                echo "<tr><td colspan='4'>No hay publicaciones.</td></tr>";
            endif;
            ?>
        </tbody>
    </table>

    <p style="margin-top: 30px;"><a href="/wp-admin/">⬅️ Volver al Escritorio de WordPress</a></p>
</div>

</body>
</html>
