<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/Producto.php';

final class ProductoService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Conexion::getConnection();
    }

    /** @return Producto[] */
    public function listar(): array
    {
        $sql = "SELECT * FROM producto ORDER BY idproducto DESC";
        $rows = $this->db->query($sql)->fetchAll();
        return array_map(fn($r) => Producto::fromArray($r), $rows);
    }

    public function obtenerPorId(int $id): ?Producto
    {
        $st = $this->db->prepare("SELECT * FROM producto WHERE idproducto = :id");
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ? Producto::fromArray($row) : null;
    }

   public function crear(Producto $p): int
    {
        $this->validar($p,false);
        $sql = "INSERT INTO producto (nombre, descripcion, precio)
                VALUES (:n, :d, :p)
                RETURNING idproducto";
        $st = $this->db->prepare($sql);
        $st->execute($p->toDbParams());
        return (int)$st->fetchColumn();
    }

     public function actualizar(int $id, Producto $p): void
    {
        $this->validar($p,true);
        $sql = "UPDATE producto
                   SET nombre=:n, descripcion=:d, precio=:p
                 WHERE idproducto=:id";
        $params = $p->toDbParams();
        $params[':id'] = $id;
        $st = $this->db->prepare($sql);
        $st->execute($params);
        if ($st->rowCount() === 0) {
            throw new RuntimeException("No se encontró el producto #$id.");
        }
    }

    public function eliminar(int $id): void
    {
        $st = $this->db->prepare("DELETE FROM producto WHERE idproducto = :id");
        $st->execute([':id' => $id]);
        if ($st->rowCount() === 0) {
            throw new RuntimeException("No se encontró el producto #$id.");
        }
    }

    private function validar(Producto $p, bool $esUpdate): void
    {
        if (trim($p->getNombre()) === '') {
            throw new InvalidArgumentException("El nombre es obligatorio.");
        }
        if ($p->getPrecio() < 0) {
            throw new InvalidArgumentException("El precio no puede ser negativo.");
        }
    }
}
