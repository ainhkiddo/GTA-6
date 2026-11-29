# R1: Enunciados Prácticos

## Curso: 2ºASIR Implantación de aplicaciones  
### Profesor: Julián Parra  
### Alumna: Ainhoa Mendoza Paredes
### Asignatura: Administración de aplicaciones web

# GTA VI
Los Santos Online (GTA VI) · Práctica de PHP
**Repositorio GitHub:** (https://github.com/ainhkiddo/GTA-6.git)

# Entregable
## Resumen de la práctica 

He creado una pequeña web en PHP para gestionar misiones de GTA VI. En el formulario se escribe el nombre del personaje, la dificultad, el protagonista y un comentario. Al enviarlo, ```procesar.php``` comprueba los datos y te lleva a ```resultados.php```, donde salen las misiones de esa dificultad y la recompensa total.

### Estructura del proyecto

```
GTA IV/
├── docker-compose.yml
└── .vscode/
    ├── launch.json
└── app/
    ├── index.php
    ├── procesar.php
    ├── resultados.php
    └── includes/
        ├── header.php
        ├── footer.php
        ├── funciones.php
        ├── config.php
        └── datos.php
```

### Cómo he probado la aplicación

1. Copié el código de cada archivo.
2. Arranqué el contenedor desde la carpeta del proyecto con el comando:
   ```
   docker compose up
   ```
3. Abrí el navegador y entré en:
   ```
   http://localhost:8080/index.php
   ```
4. Rellené el formulario y comprobé que los resultados se veían bien.

## Elementos no realizados

Ninguno. He hecho todos los pasos y las 5 mejoras.

## Problemas encontrados y su solución

- **Salía solo la cabecera al pulsar "Asignar misión".** No había guardado ```funciones.php``` y el servidor usaba la versión vieja, sin las funciones nuevas. Lo solucioné guardando todos los archivos.
- **Un comentario se veía en la página.** Había escrito ```#``` en el HTML, fuera de ```<?php ?>```, y PHP lo trató como texto. Lo cambié por un comentario dentro de PHP.
- **El filtrado estaba repetido en ```resultados.php```.** Al añadir la ordenación copié también la línea de filtrar. Borré la repetida.

## Mejoras realizadas
### 1. Función ```generarEstrellas($dificultad)```

Añadí esta función al final de ```includes/funciones.php```:

```php
function generarEstrellas(string $dificultad): string {
    $estrellas = 1;
    if ($dificultad === 'Media') $estrellas = 2;
    if ($dificultad === 'Difícil') $estrellas = 3;

    $cadena = '';
    for ($i = 0; $i < $estrellas; $i++) {
        $cadena .= '⭐';
    }
    return $cadena;
}
```

![foto](Fotos/EJ1/1.png)

En ```resultados.php```, dentro del ```foreach```, quité el bloque del paso 8 y puse esta línea:

```php
<p>Dificultad: <?php echo generarEstrellas($mision['dificultad']); ?></p>
```

![foto](Fotos/EJ1/2.png)

Y finalmente comprobé el resultado:

![foto](Fotos/EJ1/3.png)

### 2. Nuevo personaje

En ```includes/datos.php``` añadí una línea al array ```$personajes```:

```php
'Lucia' => 'Lucia Caminos'
```

![foto](Fotos/EJ2/4.png)

No hizo falta tocar ```index.php```, porque el ```foreach``` del formulario recorre el array y lo muestra solo.

Y finalemnte comprobé el resultado:

![foto](Fotos/EJ2/5.png)

### 3. Función ```obtenerMisionMasCara($misiones)```

Añadí esta función al final de ```includes/funciones.php```:

```php
function obtenerMisionMasCara(array $listaMisiones): ?array {
    $masCara = null;
    foreach ($listaMisiones as $mision) {
        if ($masCara === null || $mision['recompensa'] > $masCara['recompensa']) {
            $masCara = $mision;
        }
    }
    return $masCara;
}
```

![foto](Fotos/EJ3/6.png)

En ```resultados.php```, después de calcular el total, la llamo:

```php
$misionMasCara = obtenerMisionMasCara($misionesFiltradas);
```

![foto](Fotos/EJ3/7.png)

Y debajo del resumen económico la muestro:

```php
<?php if ($misionMasCara !== null): ?>
    <div class="card">
        <p><strong>💎 Misión más lucrativa:</strong> <?php echo htmlspecialchars($misionMasCara['nombre']); ?>
        (<?php echo MONEDA . ' ' . number_format($misionMasCara['recompensa'], 0, ',', '.'); ?>)</p>
    </div>
<?php endif; ?>
```
![foto](Fotos/EJ3/8.png)

Y finalmente comrpobé el resultado: 

![foto](Fotos/EJ3/9.png)

### 4. Campo ```comentario```

En ```includes/config.php``` añadí el límite de caracteres:

```php
define('MAX_COMENTARIO', 200);
```

![foto](Fotos/EJ4/10.png)

En ```index.php```, antes del botón, añadí el campo:

```php
<label for="comentario">Comentario (opcional, máx. <?php echo MAX_COMENTARIO; ?> caracteres):</label>
<textarea id="comentario" name="comentario" rows="3" maxlength="<?php echo MAX_COMENTARIO; ?>" placeholder="Ej: Que no se entere la policía..."></textarea>
```

![foto](Fotos/EJ4/11.png)

En ```procesar.php``` lo recojo con las otras variables y compruebo que no sea demasiado largo:

```php
$comentario = trim($_POST['comentario'] ?? '');

if (mb_strlen($comentario) > MAX_COMENTARIO) {
    header('Location: index.php?error=' . urlencode('El comentario no puede superar ' . MAX_COMENTARIO . ' caracteres'));
    exit;
}
```

Y lo añadí al ```http_build_query```:

```php
'comentario' => $comentario
```

![foto](Fotos/EJ4/12.png)

En ```resultados.php``` lo recojo y lo muestro escapado:

```php
$comentario = trim($_GET['comentario'] ?? '');
```

```php
<?php if ($comentario !== ''): ?>
    <div class="card">
        <strong>💬 Comentario:</strong><br>
        <?php echo nl2br(htmlspecialchars($comentario)); ?>
    </div>
<?php endif; ?>
```

![foto](Fotos/EJ4/13.png)

Y finalmente comrpobé el resultado:

![foto](Fotos/EJ4/14.png)

Y:

![foto](Fotos/EJ4/15.png)

### 5. Ordenar las misiones con ```usort()```

Añadí esta función al final de ```includes/funciones.php```:

```php
function ordenarPorRecompensa(array $listaMisiones): array {
    usort($listaMisiones, function (array $a, array $b): int {
        return $b['recompensa'] <=> $a['recompensa'];
    });
    return $listaMisiones;
}
```

![foto](Fotos/EJ5/16.png)

En ```resultados.php```, justo después de filtrar las misiones, la llamo:

```php
$misionesFiltradas = ordenarPorRecompensa($misionesFiltradas);
```

![foto](Fotos/EJ5/17.png)

Y finalmente comprobe el resultado:

![foto](Fotos/EJ5/18.png)

## Elementos destacables del desarrollo

- Cada cosa está en su archivo: datos, funciones, configuración y plantillas.
- Todo lo que escribe el usuario se escapa antes de mostrarlo.
- El comentario se valida en el servidor, no solo en el formulario.

## Conclusiones personales

Con esta práctica he aprendido a dividir una web en varios archivos y a ver cómo viajan los datos desde el formulario hasta los resultados.

Lo que más me ha costado fue encontrar el error de la página a medias, que era simplemente un archivo sin guardar. Ahora lo primero que compruebo es que esté todo guardado.
