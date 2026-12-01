<?php

namespace App\Entity;

use App\Db\Database;

#[\AllowDynamicProperties]
class Notificacoes_Pendencias
{
    public $id;
    public $id_notificacao;
    public $processo;
    public $id_avaliacao;
    public $id_ref;
    public $protocolo;
    public $titulo;

    public function cadastrar()
    {
        $newId = UuiuD::gera();

        if (!$this->id) {
            $this->id = $newId;
        }

        $obDatabase = new Database('notificacoes_pendencias');

        $obDatabase->insert([
            'id' => $this->id,
            'id_notificacao' => $this->id_notificacao,
            'processo' => $this->processo,
            'id_avaliacao' => $this->id_avaliacao,
            'id_ref' => $this->id_ref,
            'protocolo' => $this->protocolo,
            'titulo' => $this->titulo
        ]);

        return true;
    }

    public static function getRegistros($where = null, $order = null, $limit = null)
    {
        return (new Database('notificacoes_pendencias'))->select($where, $order, $limit)
                                                       ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function getRegistrosByNotificacao($id_notificacao)
    {
        return self::getRegistros('id_notificacao = "'.$id_notificacao.'"');
    }

}
