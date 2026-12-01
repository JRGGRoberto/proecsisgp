<<<<<<< HEAD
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

	

=======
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


	public static function getRegistrosByColegiado($campus, $id_colegiado = null)
	{
		$query = "
			SELECT p.*
			FROM pendencias p
			LEFT JOIN professores prof
				ON prof.id = p.id_avaliador
			WHERE p.campus_nome = '".$campus."'
			AND prof.id_colegiado = '".$id_colegiado."'
		";


		return (new Database('pendencias'))
			->execute($query)
			->fetchAll(PDO::FETCH_CLASS, self::class);
	}

	public static function getRegistrosAgentes($campus)
	{
		$query = "
			select p.*
			from pendencias p
			inner join agentes a
				on a.id = p.id_avaliador
			where p.campus_nome = '".$campus."'
			and exists (
				select 1
				from ca_ce_co c
				where c.ca_id = a.lotacao
				and c.campus = '".$campus."'
			)
		";

		return (new Database('pendencias'))
			->execute($query)
			->fetchAll(PDO::FETCH_CLASS, self::class);
	}

	public function atualizar($item, $dataNotificacao)
    {
        return (new Database('pendencias'))->update(
            'processo = "'.$item->processo.'" AND id_avaliacao = "'.$item->id_avaliacao.'"',
            [
                'ultima_notificacao' => $dataNotificacao
            ]
        );
    }
	

>>>>>>> af7704825ceb3f137c1b4f6ae8e3f065a3a24d11
}