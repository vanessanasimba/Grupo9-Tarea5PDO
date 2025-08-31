<?php
declare(strict_types=1);

final class Producto
{
    private ?int $idproducto;
    private string $nombre;
    private ?string $descripcion;
    private float $precio;
    private ?string $creado;

    public function __construct(
        ?int $idproducto,
        string $nombre,
        ?string $descripcion,
        float $precio,
        ?string $creado = null
    ) {
        $this->idproducto = $idproducto;
        $this->nombre     = $nombre;
        $this->descripcion= $descripcion;
        $this->precio     = $precio;
        $this->creado     = $creado;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['idproducto']) ? (int)$row['idproducto'] : null,
            (string)($row['nombre'] ?? ''),
            isset($row['descripcion']) ? (string)$row['descripcion'] : null,
            isset($row['precio']) ? (float)$row['precio'] : 0.0,
            isset($row['creado']) ? (string)$row['creado'] : null
        );
    }

    // Getters / Setters
    public function getId(): ?int { return $this->idproducto; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $v): void { $this->nombre = $v; }

    public function getDescripcion(): ?string { return $this->descripcion; }
    public function setDescripcion(?string $v): void { $this->descripcion = $v; }

    public function getPrecio(): float { return $this->precio; }
    public function setPrecio(float $v): void { $this->precio = $v; }

    public function getCreado(): ?string { return $this->creado; }
    public function setCreado(?string $v): void { $this->creado = $v; }

    public function toDbParams(): array
    {
        return [
            ':n' => $this->nombre,
            ':d' => $this->descripcion,
            ':p' => $this->precio
        ];
    }
}
