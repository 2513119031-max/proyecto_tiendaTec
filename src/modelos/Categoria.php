<?php
declare(strict_types=1);


class Categoria
{
    private int $id;
    private string $nombre;
    private string $descripcion;
    private bool $activa;
    private int $orden;

    public function __construct(
        int $id,
        string $nombre,
        string $descripcion = '',
        bool $activa = true,
        int $orden = 0
    ) {
        if (trim($nombre) === '') {
            throw new InvalidArgumentException('El nombre de la categoría no puede estar vacío.');
        }

        $this->id = $id;
        $this->nombre = trim($nombre);
        $this->descripcion = trim($descripcion);
        $this->activa = $activa;
        $this->orden = $orden;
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

    public function estaActiva(): bool
    {
        return $this->activa;
    }

    public function obtenerOrden(): int
    {
        return $this->orden;
    }

    
    public function activar(): void
    {
        $this->activa = true;
    }

    public function desactivar(): void
    {
        $this->activa = false;
    }


    public static function desdeArreglo(array $datos): self
    {
        return new self(
            (int) ($datos['id'] ?? 0),
            (string) ($datos['nombre'] ?? ''),
            (string) ($datos['descripcion'] ?? ''),
            (bool) ($datos['activa'] ?? true),
            (int) ($datos['orden'] ?? 0)
        );
    }
}