<?php
declare(strict_types=1);

final class Titulo
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $sql = 'SELECT t.id_titulo,t.titulo,t.tipo,t.id_pub,t.precio,t.fecha_pub,p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub=t.id_pub ORDER BY t.titulo';
        return $this->db->query($sql)->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo=:id');
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch() ?: null;
    }

    public function getPublishers(): array
    {
        return $this->db->query('SELECT id_pub,nombre_pub FROM publicadores ORDER BY nombre_pub')->fetchAll();
    }

    public function countAll(): int { return (int)$this->db->query('SELECT COUNT(*) FROM titulos')->fetchColumn(); }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare('INSERT INTO titulos (id_titulo,titulo,tipo,id_pub,precio,avance,total_ventas,notas,fecha_pub,contrato) VALUES (:id,:titulo,:tipo,:pub,:precio,NULL,NULL,:notas,:fecha,:contrato)');
        return $stmt->execute($this->parameters($d));
    }

    public function update(string $id, array $d): bool
    {
        $params = $this->parameters($d); $params['id'] = $id;
        $stmt = $this->db->prepare('UPDATE titulos SET titulo=:titulo,tipo=:tipo,id_pub=:pub,precio=:precio,notas=:notas,fecha_pub=:fecha,contrato=:contrato WHERE id_titulo=:id');
        return $stmt->execute($params);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo=:id');
        return $stmt->execute(['id'=>$id]);
    }

    private function parameters(array $d): array
    {
        return ['id'=>$d['id_titulo'],'titulo'=>$d['titulo'],'tipo'=>$d['tipo'],'pub'=>$d['id_pub'],'precio'=>$d['precio'],'notas'=>$d['notas'],'fecha'=>$d['fecha_pub'],'contrato'=>$d['contrato']];
    }
}
