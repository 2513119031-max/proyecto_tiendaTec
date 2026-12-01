<?php
declare(strict_types=1);

require_once __DIR__ . '/Categoria.php';


class Producto
{
    private int $id;
    private string $nombre;
    private string $descripcion;
    private float $precio;
    private int $stock;
    private Categoria $categoria;
    private string $imagen;

    public function __construct(
        int $id,
        string $nombre,
        string $descripcion,
        float $precio,
        int $stock,
        Categoria $categoria,
        string $imagen = ''
    ) {
        if (trim($nombre) === '') {
            throw new InvalidArgumentException('El nombre del producto no puede estar vacío.');
        }
        if ($precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }
        if ($stock < 0) {
            throw new InvalidArgumentException('El stock no puede ser negativo.');
        }

        $this->id = $id;
        $this->nombre = trim($nombre);
        $this->descripcion = trim($descripcion);
        $this->precio = $precio;
        $this->stock = $stock;
        $this->categoria = $categoria;
        $this->imagen = trim($imagen);
    }

    

    public function obtenerId(): int
    {
        return $this->id;
    }

    public function obtenerNombre(): string
    {
        return $this->nombre;
    }

    public function obtenerDescripcion(): string
    {
        return $this->descripcion;
    }

    public function obtenerPrecio(): float
    {
        return $this->precio;
    }

    public function obtenerStock(): int
    {
        return $this->stock;
    }

    public function obtenerCategoria(): Categoria
    {
        return $this->categoria;
    }

    public function obtenerImagen(): string
    {
        return $this->imagen;
    }
// ---------- Métodos de comportamiento ----------

    /** Precio listo para mostrar, por ejemplo "$200.00". */
    public function obtenerPrecioFormateado(): string
    {
        return '$' . number_format($this->precio, 2);
    }

 
    public function estaDisponible(): bool
    {
        return $this->stock > 0;
    }

    
    public function precioConDescuento(float $porcentaje): float
    {
        if ($porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException('El descuento debe estar entre 0 y 100.');
        }

        return round($this->precio * (1 - $porcentaje / 100), 2);
    }

   
    public function vender(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor que cero.');
        }
        if ($cantidad > $this->stock) {
            throw new InvalidArgumentException('No hay stock suficiente.');
        }

        $this->stock -= $cantidad;
    }

   
    public static function desdeArreglo(array $datos): self
    {
        $categoria = $datos['categoria'] ?? '';

        if (is_string($categoria)) {
           
            $categoria = Categoria::desdeArreglo(['nombre' => $categoria]);
        } elseif (is_array($categoria)) {
            $categoria = Categoria::desdeArreglo($categoria);
        }

        if (!$categoria instanceof Categoria) {
            throw new InvalidArgumentException('La categoría del producto no es válida.');
        }

        return new self(
            (int) ($datos['id'] ?? 0),
            (string) ($datos['nombre'] ?? ''),
            (string) ($datos['descripcion'] ?? ''),
            (float) ($datos['precio'] ?? 0),
            (int) ($datos['stock'] ?? 0),
            $categoria,
            (string) ($datos['imagen'] ?? '')
        );
    }
}