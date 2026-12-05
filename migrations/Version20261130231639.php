<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130231639 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE archivo_reporte_generado (id INT AUTO_INCREMENT NOT NULL, fecha_generacion DATETIME NOT NULL, ruta_archivo VARCHAR(255) NOT NULL, periodo_desde DATE NOT NULL, periodo_hasta DATE NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE archivo_reporte_generado_turno (archivo_reporte_generado_id INT NOT NULL, turno_id INT NOT NULL, INDEX IDX_F07055A599B0F7C9 (archivo_reporte_generado_id), INDEX IDX_F07055A569C5211E (turno_id), PRIMARY KEY (archivo_reporte_generado_id, turno_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE categoria (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, descripcion LONGTEXT DEFAULT NULL, activo TINYINT NOT NULL, UNIQUE INDEX UNIQ_4E10122D3A909126 (nombre), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE detalle_venta (id INT AUTO_INCREMENT NOT NULL, sub_total NUMERIC(10, 2) NOT NULL, cantidad INT DEFAULT NULL, importe NUMERIC(10, 2) NOT NULL, precio_compra_historico NUMERIC(10, 2) DEFAULT NULL, clasificacion_reporte VARCHAR(30) NOT NULL, venta_id INT NOT NULL, producto_servicio_id INT NOT NULL, INDEX IDX_5191A401F2A5805D (venta_id), INDEX IDX_5191A401A5AADE5D (producto_servicio_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE egreso_caja (id INT AUTO_INCREMENT NOT NULL, nombre_destinatario VARCHAR(150) NOT NULL, importe NUMERIC(10, 2) NOT NULL, url_factura_foto VARCHAR(255) DEFAULT NULL, fecha_hora DATETIME NOT NULL, nota VARCHAR(255) DEFAULT NULL, turno_id INT NOT NULL, tipo_egreso_id INT NOT NULL, INDEX IDX_6421D52969C5211E (turno_id), INDEX IDX_6421D529AF44F82A (tipo_egreso_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE ingreso_externo (id INT AUTO_INCREMENT NOT NULL, importe NUMERIC(10, 2) NOT NULL, fecha_hora DATETIME NOT NULL, turno_id INT NOT NULL, tipo_ingreso_id INT NOT NULL, INDEX IDX_635AC85F69C5211E (turno_id), INDEX IDX_635AC85F768888F3 (tipo_ingreso_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE movimiento_stock (id INT AUTO_INCREMENT NOT NULL, tipo_movimiento VARCHAR(30) NOT NULL, observacion VARCHAR(255) DEFAULT NULL, fecha_hora DATETIME NOT NULL, producto_servicio_id INT NOT NULL, turno_id INT NOT NULL, detalle_venta_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_4AEEC2D02AE07569 (detalle_venta_id), INDEX IDX_4AEEC2D0A5AADE5D (producto_servicio_id), INDEX IDX_4AEEC2D069C5211E (turno_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE producto_servicio (id INT AUTO_INCREMENT NOT NULL, codigo VARCHAR(50) NOT NULL, nombre VARCHAR(150) NOT NULL, tipo VARCHAR(20) NOT NULL, precio_compra NUMERIC(10, 2) DEFAULT NULL, precio_venta NUMERIC(10, 2) DEFAULT NULL, cantidad_actual INT DEFAULT NULL, activo TINYINT NOT NULL, categoria_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_E31583FF20332D99 (codigo), INDEX IDX_E31583FF3397707A (categoria_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tipo_egreso (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, requiere_factura TINYINT NOT NULL, UNIQUE INDEX UNIQ_165552F3A909126 (nombre), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tipo_ingreso (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_DF6205BF3A909126 (nombre), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE turno (id INT AUTO_INCREMENT NOT NULL, nombres_responsables VARCHAR(150) NOT NULL, fecha DATE NOT NULL, numero_turno SMALLINT NOT NULL, efectivo_inicial NUMERIC(10, 2) NOT NULL, sube_inicial NUMERIC(10, 2) NOT NULL, tarjetas_inicial NUMERIC(10, 2) NOT NULL, carga_virtual_inicial NUMERIC(10, 2) NOT NULL, estado VARCHAR(25) NOT NULL, hora_apertura DATETIME NOT NULL, hora_cierre DATETIME DEFAULT NULL, usuario_id INT NOT NULL, INDEX IDX_E7976762DB38439E (usuario_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE usuario (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nombre VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE venta (id INT AUTO_INCREMENT NOT NULL, fecha_hora DATETIME NOT NULL, metodo_pago VARCHAR(20) NOT NULL, total_venta NUMERIC(10, 2) NOT NULL, estado VARCHAR(20) NOT NULL, fecha_anulacion DATETIME DEFAULT NULL, turno_id INT NOT NULL, INDEX IDX_8FE7EE5569C5211E (turno_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE archivo_reporte_generado_turno ADD CONSTRAINT FK_F07055A599B0F7C9 FOREIGN KEY (archivo_reporte_generado_id) REFERENCES archivo_reporte_generado (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE archivo_reporte_generado_turno ADD CONSTRAINT FK_F07055A569C5211E FOREIGN KEY (turno_id) REFERENCES turno (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE detalle_venta ADD CONSTRAINT FK_5191A401F2A5805D FOREIGN KEY (venta_id) REFERENCES venta (id)');
        $this->addSql('ALTER TABLE detalle_venta ADD CONSTRAINT FK_5191A401A5AADE5D FOREIGN KEY (producto_servicio_id) REFERENCES producto_servicio (id)');
        $this->addSql('ALTER TABLE egreso_caja ADD CONSTRAINT FK_6421D52969C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE egreso_caja ADD CONSTRAINT FK_6421D529AF44F82A FOREIGN KEY (tipo_egreso_id) REFERENCES tipo_egreso (id)');
        $this->addSql('ALTER TABLE ingreso_externo ADD CONSTRAINT FK_635AC85F69C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE ingreso_externo ADD CONSTRAINT FK_635AC85F768888F3 FOREIGN KEY (tipo_ingreso_id) REFERENCES tipo_ingreso (id)');
        $this->addSql('ALTER TABLE movimiento_stock ADD CONSTRAINT FK_4AEEC2D0A5AADE5D FOREIGN KEY (producto_servicio_id) REFERENCES producto_servicio (id)');
        $this->addSql('ALTER TABLE movimiento_stock ADD CONSTRAINT FK_4AEEC2D069C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
        $this->addSql('ALTER TABLE movimiento_stock ADD CONSTRAINT FK_4AEEC2D02AE07569 FOREIGN KEY (detalle_venta_id) REFERENCES detalle_venta (id)');
        $this->addSql('ALTER TABLE producto_servicio ADD CONSTRAINT FK_E31583FF3397707A FOREIGN KEY (categoria_id) REFERENCES categoria (id)');
        $this->addSql('ALTER TABLE turno ADD CONSTRAINT FK_E7976762DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE venta ADD CONSTRAINT FK_8FE7EE5569C5211E FOREIGN KEY (turno_id) REFERENCES turno (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE archivo_reporte_generado_turno DROP FOREIGN KEY FK_F07055A599B0F7C9');
        $this->addSql('ALTER TABLE archivo_reporte_generado_turno DROP FOREIGN KEY FK_F07055A569C5211E');
        $this->addSql('ALTER TABLE detalle_venta DROP FOREIGN KEY FK_5191A401F2A5805D');
        $this->addSql('ALTER TABLE detalle_venta DROP FOREIGN KEY FK_5191A401A5AADE5D');
        $this->addSql('ALTER TABLE egreso_caja DROP FOREIGN KEY FK_6421D52969C5211E');
        $this->addSql('ALTER TABLE egreso_caja DROP FOREIGN KEY FK_6421D529AF44F82A');
        $this->addSql('ALTER TABLE ingreso_externo DROP FOREIGN KEY FK_635AC85F69C5211E');
        $this->addSql('ALTER TABLE ingreso_externo DROP FOREIGN KEY FK_635AC85F768888F3');
        $this->addSql('ALTER TABLE movimiento_stock DROP FOREIGN KEY FK_4AEEC2D0A5AADE5D');
        $this->addSql('ALTER TABLE movimiento_stock DROP FOREIGN KEY FK_4AEEC2D069C5211E');
        $this->addSql('ALTER TABLE movimiento_stock DROP FOREIGN KEY FK_4AEEC2D02AE07569');
        $this->addSql('ALTER TABLE producto_servicio DROP FOREIGN KEY FK_E31583FF3397707A');
        $this->addSql('ALTER TABLE turno DROP FOREIGN KEY FK_E7976762DB38439E');
        $this->addSql('ALTER TABLE venta DROP FOREIGN KEY FK_8FE7EE5569C5211E');
        $this->addSql('DROP TABLE archivo_reporte_generado');
        $this->addSql('DROP TABLE archivo_reporte_generado_turno');
        $this->addSql('DROP TABLE categoria');
        $this->addSql('DROP TABLE detalle_venta');
        $this->addSql('DROP TABLE egreso_caja');
        $this->addSql('DROP TABLE ingreso_externo');
        $this->addSql('DROP TABLE movimiento_stock');
        $this->addSql('DROP TABLE producto_servicio');
        $this->addSql('DROP TABLE tipo_egreso');
        $this->addSql('DROP TABLE tipo_ingreso');
        $this->addSql('DROP TABLE turno');
        $this->addSql('DROP TABLE usuario');
        $this->addSql('DROP TABLE venta');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
