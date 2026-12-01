<?php

namespace App\Entity;

use App\Db\Database;

#[\AllowDynamicProperties]
class Notificacoes
{
    public $id;
    public $id_usuario;
    public $destinatario;
    public $nome_destinatario;
    public $categoria;
    public $assunto;
    public $mensagem;
    public $status;
    public $created_at;

    public function cadastrar()
    {
        $newId = UuiuD::gera();

        if (!$this->id) {
            $this->id = $newId;
        }

        $obDatabase = new Database('notificacoes');

        $obDatabase->insert([
            'id' => $this->id,
            'id_usuario' => $this->id_usuario,
            'destinatario' => $this->destinatario,
            'nome_destinatario' => $this->nome_destinatario,
            'categoria' => $this->categoria,
            'assunto' => $this->assunto,
            'mensagem' => $this->mensagem,
            'status' => $this->status
        ]);

        return true;
    }

    public function atualizarStatus()
    {
        return (new Database('notificacoes'))->update(
            'id = "'.$this->id.'"',
            [
                'status' => $this->status
            ]
        );
    }

    public static function getRegistros($where = null, $order = null, $limit = null)
    {
        return (new Database('notificacoes'))->select($where, $order, $limit)
                                            ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function getRegistro($id)
    {
        return (new Database('notificacoes'))->select('id = "'.$id.'"')
                                            ->fetchObject(self::class);
    }
}
