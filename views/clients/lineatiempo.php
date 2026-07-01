<?php
// Evitar warnings si hay algún detalle menor
ini_set('display_errors', 0);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("../../config/conexion.php");

$expediente_lt = $expediente ?? '';

if (empty($expediente_lt)) {
    echo "<div class='alert alert-warning'>No se encontró el expediente.</div>";
} else {
    // Obtenemos todas las tareas del expediente
    $sql_tl = "SELECT t.*, 
                      CONCAT(u.nom_u, ' ', u.apellidop_u) as nombre_ejecutivo,
                      CONCAT(u2.nom_u, ' ', u2.apellidop_u) as nombre_asignador
               FROM TAREAS t 
               LEFT JOIN USUARIOS u ON t.usuario_asignado_a_tarea = u.usuario 
               LEFT JOIN USUARIOS u2 ON t.usuario_ingreso = u2.usuario
               WHERE t.expediente_cu = '$expediente_lt' 
               ORDER BY t.id_tarea DESC";
    $res_tl = mysqli_query($conexion, $sql_tl);
?>

<style>
    .timeline-container {
        position: relative;
        padding: 20px 0;
        margin-left: 10px;
    }
    .timeline-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 20px;
        height: 100%;
        width: 4px;
        background: #1f3b73;
        border-radius: 2px;
    }
    .timeline-item {
        position: relative;
        padding-left: 55px;
        margin-bottom: 25px;
    }
    .timeline-icon {
        position: absolute;
        left: 10px;
        top: 10px;
        width: 24px;
        height: 24px;
        background: white;
        border: 4px solid #1f3b73;
        border-radius: 50%;
        z-index: 1;
        transition: transform 0.3s;
    }
    .timeline-icon.hecha {
        border-color: #198754;
        background: #198754;
    }
    .timeline-icon.pendiente {
        border-color: #ffc107;
        background: #ffc107;
    }
    .timeline-icon.atrasada {
        border-color: #dc3545;
        background: #dc3545;
    }
    .timeline-item:hover .timeline-icon {
        transform: scale(1.3);
    }
    .timeline-card {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        position: relative;
        transition: box-shadow 0.3s;
    }
    .timeline-card:hover {
        box-shadow: 0 6px 12px rgba(31, 59, 115, 0.15);
        border-color: #1f3b73;
    }
    .tl-date {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: bold;
    }
    .tl-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f1f1f1;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .tl-link {
        background-color: #e0f2fe;
        color: #0284c7;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 10px;
        border: 1px dashed #0284c7;
    }
    .tl-cuerpo {
        font-size: 0.95rem;
    }
    @media (max-width: 768px) {
        .timeline-container {
            margin-left: 0;
            padding: 10px 0;
        }
        .timeline-container::before {
            left: 10px;
        }
        .timeline-item {
            padding-left: 35px;
            margin-bottom: 15px;
        }
        .timeline-icon {
            left: 0;
            width: 20px;
            height: 20px;
            top: 15px;
        }
        .timeline-card {
            padding: 15px;
        }
        .tl-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .tl-header .text-end {
            text-align: left !important;
            margin-top: 10px;
        }
    }
</style>

<div class="p-3 bg-light rounded shadow-sm border mb-4">
    <h5 class="text-primary fw-bold mb-0"><i class="bi bi-diagram-3-fill"></i> Bitácora de Tareas (Línea del Tiempo)</h5>
    <p class="text-muted small mb-0 mt-1">Aquí puedes ver el historial cronológico y la secuencia de cómo se han derivado las tareas.</p>
</div>

<?php if (mysqli_num_rows($res_tl) > 0): ?>
    <div class="timeline-container">
        <?php 
        $hoy = date("Y-m-d");
        while ($t = mysqli_fetch_assoc($res_tl)): 
            $estatus_bd = strtolower(trim($t['estatus_tarea']));
            $fecha_limpia = substr(trim($t['fecha_tarea']), 0, 10);
            
            $clase_icono = "pendiente";
            $badge_estatus = "<span class='badge bg-warning text-dark'>Pendiente</span>";

            if ($estatus_bd === 'hecha') {
                $clase_icono = "hecha";
                $badge_estatus = "<span class='badge bg-success'>Hecha</span>";
            } elseif ($fecha_limpia !== "" && $fecha_limpia < $hoy) {
                $clase_icono = "atrasada";
                $badge_estatus = "<span class='badge bg-danger'>Atrasada</span>";
            }
        ?>
        <div class="timeline-item" id="tl-item-<?= $t['id_tarea'] ?>" data-id="<?= $t['id_tarea'] ?>" data-parent="<?= $t['tarea_previa_id'] ?: '' ?>">
            <div class="timeline-icon <?= $clase_icono ?>"></div>
            <div class="timeline-card">
                <?php if (!empty($t['tarea_previa_id'])): ?>
                    <div class="tl-link">
                        <i class="bi bi-arrow-return-right"></i> Derivada de la Tarea #<?= $t['tarea_previa_id'] ?>
                    </div>
                <?php endif; ?>
                
                <div class="tl-header">
                    <div>
                        <span class="badge bg-primary fs-6 me-2 mb-2 mb-md-0">#<?= $t['id_tarea'] ?></span>
                        <span class="fw-bold text-dark fs-5 d-block d-md-inline mb-2 mb-md-0"><?= htmlspecialchars($t['tipo_tarea']) ?></span>
                        <button class="btn btn-sm btn-outline-primary mt-2 mt-md-0 ms-md-3 btn-aislar-hilo" data-id="<?= $t['id_tarea'] ?>" title="Aislar este hilo de tareas">
                            <i class="bi bi-eye"></i> Ver Hilo
                        </button>
                    </div>
                    <div class="text-end">
                        <?= $badge_estatus ?>
                        <div class="tl-date mt-1"><i class="bi bi-calendar-event"></i> <?= date("d/m/Y", strtotime($t['fecha_tarea'])) ?></div>
                    </div>
                </div>

                <div class="tl-cuerpo text-secondary mb-3">
                    <strong>Descripción:</strong> <?= nl2br(htmlspecialchars($t['descripcion_tarea'])) ?>
                </div>

                <div class="row bg-light p-2 rounded-top border border-bottom-0">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <small class="text-muted d-block">Asignada por:</small>
                        <span class="fw-bold text-dark"><i class="bi bi-person-fill-up"></i> <?= htmlspecialchars($t['nombre_asignador'] ?: ($t['usuario_ingreso'] ?: 'Sistema')) ?></span>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <small class="text-muted d-block">Asignada a:</small>
                        <span class="fw-bold text-dark"><i class="bi bi-person-badge"></i> <?= htmlspecialchars($t['nombre_ejecutivo'] ?: $t['usuario_asignado_a_tarea']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Juzgado Origen:</small>
                        <span class="fw-bold text-dark"><i class="bi bi-bank"></i> <?= htmlspecialchars($t['juzgado_tarea'] ?: 'N/A') ?></span>
                    </div>
                </div>
                <div class="row bg-light p-2 rounded-bottom border">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <small class="text-muted d-block">Exp. Juzgado:</small>
                        <span class="fw-bold text-dark"><i class="bi bi-folder2-open"></i> <?= htmlspecialchars($t['expediente_juzgado'] ?: 'N/A') ?></span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Exhorto:</small>
                        <span class="fw-bold text-dark"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($t['numero_exhorto'] ?: 'N/A') ?></span>
                    </div>
                </div>

                <?php if (!empty($t['comentarios_tarea'])): ?>
                <div class="mt-3 p-2 border-start border-3 border-info bg-white">
                    <small class="text-muted d-block fw-bold"><i class="bi bi-chat-left-text"></i> Comentarios / Resultado:</small>
                    <span class="fst-italic"><?= nl2br(htmlspecialchars($t['comentarios_tarea'])) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="alert alert-secondary text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted"></i>
        <h5 class="mt-3">Aún no hay tareas registradas para este expediente.</h5>
    </div>
<?php endif; ?>

<?php } ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const container = document.querySelector('.timeline-container');
    if (!container) return;

    let isFiltered = false;

    container.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-aislar-hilo');
        if (!btn) return;

        if (isFiltered) {
            // Restaurar vista
            document.querySelectorAll('.timeline-item').forEach(item => {
                item.style.display = 'block';
                item.classList.add('fade-in');
            });
            document.querySelectorAll('.btn-aislar-hilo').forEach(b => {
                b.innerHTML = '<i class="bi bi-eye"></i> Ver Hilo';
                b.classList.replace('btn-warning', 'btn-outline-primary');
            });
            isFiltered = false;
            return;
        }

        const targetId = btn.getAttribute('data-id');
        const allItems = Array.from(document.querySelectorAll('.timeline-item'));
        
        const nodes = {};
        allItems.forEach(item => {
            nodes[item.getAttribute('data-id')] = {
                id: item.getAttribute('data-id'),
                parent: item.getAttribute('data-parent'),
                el: item
            };
        });

        const relatedIds = new Set();
        
        // 1. Rastrear ancestros (hacia arriba)
        let curr = targetId;
        while (curr && nodes[curr]) {
            relatedIds.add(curr);
            curr = nodes[curr].parent;
        }

        // 2. Rastrear descendientes (hacia abajo)
        function findDescendants(id) {
            Object.values(nodes).forEach(n => {
                if (n.parent === id) {
                    relatedIds.add(n.id);
                    findDescendants(n.id);
                }
            });
        }
        findDescendants(targetId);

        // 3. Ocultar los que no son del hilo
        allItems.forEach(item => {
            if (!relatedIds.has(item.getAttribute('data-id'))) {
                item.style.display = 'none';
            } else {
                item.style.display = 'block';
            }
        });

        // 4. Cambiar estado visual del botón
        btn.innerHTML = '<i class="bi bi-eye-slash"></i> Mostrar Todo';
        btn.classList.replace('btn-outline-primary', 'btn-warning');
        isFiltered = true;
    });
});
</script>
