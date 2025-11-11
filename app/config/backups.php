<?php
// Configuración avanzada del sistema de backups
return [
    // Compresión automática
    'compresion' => true,
    
    // Retención de backups (días)
    'mantener_dias' => 30,
    
    // Tamaño máximo por archivo
    'tamaño_maximo' => '500MB',
    
    // Notificaciones
    'notificaciones' => true,
    
    // Rate limiting (intentos por tiempo)
    'rate_limiting' => [
        'exportar' => 1,    // 1 vez cada 30 segundos
        'importar' => 1,    // 1 vez cada 30 segundos  
        'limpiar' => 1,     // 1 vez cada 60 segundos
        'eliminar' => 3,    // 3 veces cada 10 segundos
        'descargar' => 5,   // 5 veces cada 5 segundos
    ],
    
    // Tablas a excluir de backups (opcional)
    'tablas_excluir' => ['logs_antiguos', 'cache_temp'],
    
    // Tablas esenciales (para verificación de integridad)
    'tablas_esenciales' => ['usuario', 'estudiantes', 'especialidades', 'asignaturas'],
    
    // Backup automático programado
    'backup_automatico' => [
        'habilitado' => false,
        'hora' => '02:00',
        'tipo' => 'completo'
    ],
    
    // Configuración de compresión
    'compresion_config' => [
        'nivel' => 9, // Máxima compresión
        'formato' => 'zip'
    ]
];