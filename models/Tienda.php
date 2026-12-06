<?php
declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        return $this->db->query('SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos FROM tiendas ORDER BY nombre_tienda')->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function countAll(): int { return (int)$this->db->query('SELECT COUNT(*) FROM tiendas')->fetchColumn(); }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare('INSERT INTO tiendas (id_tienda,nombre_tienda,direcc_tienda,ciudad,estado,pais,cod_postal,terminos) VALUES (:id,:nombre,:direccion,:ciudad,:estado,:pais,:postal,:terminos)');
        return $stmt->execute($this->parameters($data));
    }

    public function update(string $id, array $data): bool
    {
        $params = $this->parameters($data);
        $params['id'] = $id;
        $stmt = $this->db->prepare('UPDATE tiendas SET nombre_tienda=:nombre,direcc_tienda=:direccion,ciudad=:ciudad,estado=:estado,pais=:pais,cod_postal=:postal,terminos=:terminos WHERE id_tienda=:id');
        return $stmt->execute($params);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function parameters(array $d): array
    {
        return ['id'=>$d['id_tienda'],'nombre'=>$d['nombre_tienda'],'direccion'=>$d['direcc_tienda'],'ciudad'=>$d['ciudad'],'estado'=>$d['estado'],'pais'=>$d['pais'],'postal'=>$d['cod_postal'],'terminos'=>$d['terminos']];
    }
}
