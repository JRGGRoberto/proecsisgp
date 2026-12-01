<?php

namespace App\Entity;

use \App\Db\Database;
use \PDO;

#[\AllowDynamicProperties]

class Pendencias {
    public $id;	
    public $processo;
	public $id_avaliacao;
	public $id_ref;
	public $protocolo;
	public $titulo;
	public $versao;
	public $fase_seq;
	public $form;
	public $tp_instancia;
	public $id_instancia;
	public $id_avaliador;
	public $responsavel_nome;
	public $responsavel_email;
	public $responsavel_funcao;
	public $campus_id;
	public $campus_nome;
	public $created_at;
	public $updated_at;
	public $dias_parados;

    public static function getRegistros($where = null, $order = null, $limit = null)
    {
        return (new Database('pendencias'))->select($where, $order, $limit)
                                ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

	public static function getRegistrosCampus($campusNome)
	{
		return (new Database('pendencias'))
			->select("campus_nome = '".$campusNome."'")
			->fetchAll(PDO::FETCH_CLASS, self::class);
	}

	

}