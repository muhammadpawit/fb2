<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Monitoring extends CI_Controller {

	public $layout;
	public $page;
	public $url;
	public $login;
	public $auth;
	public $session;
	public $GlobalModel;
	public $input;
	public $db;
	public $ReportModel;
	public $upload;
	public $viewData;
	public $pdfgenerator;
	public $pagination;
	public $uri;
	public $pdf;
	public $data;
	public $bg_warning;
	public $bg_danger;
	public $bg_success;
	public $bg_info;
	public $image_lib;
	public $AdjustModel;
	public $Report;


	function __construct() {
		parent::__construct();
		//sessionLogin(URLPATH."\\".$this->uri->segment(1));
		//session(dirname(__FILE__)."\\".$this->uri->segment(1).'.php');
		$this->load->model('ReportModel');
		$this->load->model('GlobalModel');
		$this->load->model('Report');
		$this->page='newtheme/page/monitoring/';
		$this->layout='newtheme/page/';
		$this->login 		= BASEURL.'login';
		$this->auth 	= $this->session->userdata('id_user');
		if(empty($this->auth)) {redirect($this->login);}
	}

	public function index() {
		$data			=[];
		$data['celana']	=[];
		$data['kemeja']	=[];
		$data['kaos']	=[];
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
			$rekap1=$get['tanggal1'];
		}else{
			//$tanggal1=date('Y-m-d',strtotime("first day of this month"));
			$tanggal1=periodeproduksi()['tahun'].'-'.periodeproduksi()['bulan'].'-01';
		}

		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
			//$rekap2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d',strtotime("last day of this month"));
			//$rekap2=date('Y-m-d',strtotime("last day of this month"));
		}

		if(isset($get['cat'])){
			$cat=$get['cat'];
		}else{
			$cat=null;
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;

		$data['title']='Monitoring PO Terpotong';
    	$data['rekappotongan']=[];
    	$j=1;
		$pdz=0;
		$ppcs=0;
		$jmlpo=0;
		$arpo=array(
			array('type'=>'Kemeja','id'=>1),
			array('type'=>'Kaos','id'=>2),
			array('type'=>'Celana','id'=>3),
			array('type'=>'Seragam','id'=>4),
			array('type'=>'Tambahan','id'=>5),
		);
		// $d=$this->ReportModel->ge('assas',2);
		// pre($d);
		foreach($arpo as $arp){
			$pdz=$this->ReportModel->ppcs_filter($arp['id'],$tanggal1,$tanggal2);
			$jmlpo=$this->ReportModel->ppcsjml_filter($arp['id'],$tanggal1,$tanggal2);
			$data['rekappotongan'][]=array(
				'no'=>$j,
				'id'=>$arp['id'],
				'type'=>$arp['type'],
				'pdz'=>$pdz/12,
				'ppcs'=>$pdz,
				'jmlpo'=>($jmlpo),
			);
			$j++;
		}

		// kemeja
		$kemeja=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>1,'tampil'=>1));
		$nok=1;
		foreach($kemeja as $k){
			$perkalian=$k['perkalian'];
			if($this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2) > 0){
			$data['kemeja'][]=array(
				'no'=>$nok++,
				'nama'=>strtoupper($k['nama_jenis_po']),
				'jmlpo'=>$this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2),
				'pdz'=>$this->ReportModel->ge($k['nama_jenis_po'],2,$tanggal1,$tanggal2),
				'ppcs'=>$this->ReportModel->ge($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
				'size'=>$this->ReportModel->ge_size($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
			);
			}
		}
		
		// kaos 
		$kaos=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>2,'tampil'=>1));
		$nokaos=1;
		foreach($kaos as $k){
			$pos = strpos($k['nama_jenis_po'],"J");
			$po = substr($k['nama_jenis_po'], 0,3);
			if($this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2) > 0){
			$data['kaos'][]=array(
				'no'=>$nokaos++,
				'nama'=>!empty($pos)?$po.'-'.substr($k['nama_jenis_po'], $pos):$k['nama_jenis_po'],
				'jmlpo'=>$this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2),
				'pdz'=>$this->ReportModel->ge($k['nama_jenis_po'],2,$tanggal1,$tanggal2),
				'ppcs'=>$this->ReportModel->ge($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
				'size'=>$this->ReportModel->ge_size($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
			);
			}
		}

		//pre($data['kaos']);

		// celana
		$celana=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>3,'tampil'=>1));
		$nocelana=1;
		foreach($celana as $k){
			$pos = strpos($k['nama_jenis_po'],"j");
			if($this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2) > 0){
			$data['celana'][]=array(
				'no'=>$nocelana++,
				'nama'=>strtoupper($k['nama_jenis_po']) .' '.$pos,
				'jmlpo'=>$this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2),
				'pdz'=>$this->ReportModel->ge($k['nama_jenis_po'],2,$tanggal1,$tanggal2),
				'ppcs'=>$this->ReportModel->ge($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
				'size'=>$this->ReportModel->ge_size($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
			);
			}
		}

		// seragam & tambahan
		foreach(array('seragam'=>4,'tambahan'=>5) as $key=>$idj){
			$data[$key]=[];
			$list=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>$idj,'tampil'=>1));
			$no=1;
			foreach($list as $k){
				$jml=$this->ReportModel->ge($k['nama_jenis_po'],1,$tanggal1,$tanggal2);
				if($jml > 0){
					$data[$key][]=array(
						'no'=>$no++,
						'nama'=>strtoupper($k['nama_jenis_po']),
						'jmlpo'=>$jml,
						'pdz'=>$this->ReportModel->ge($k['nama_jenis_po'],2,$tanggal1,$tanggal2),
						'ppcs'=>$this->ReportModel->ge($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
						'size'=>$this->ReportModel->ge_size($k['nama_jenis_po'],3,$tanggal1,$tanggal2),
					);
				}
			}
		}

		$data['page']=$this->page.'monitoring';
		$this->load->view($this->layout.'main',$data);
	}

	public function kirimsetorcmt() {
		$data=[];
		$data['title']='Monitoring Kirim Setor CMT ';
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("monday this week"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d',strtotime('last day of this month'));
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
    	$j=1;
		$pdz=0;
		$ppcs=0;
		$jmlpo=0;
		$arpo=array(
			array('type'=>'Kemeja','id'=>1),
			array('type'=>'Kaos','id'=>2),
			array('type'=>'Celana','id'=>3),
			array('type'=>'Seragam','id'=>4),
			array('type'=>'Tambahan','id'=>5),
		);
		
		// Cek pengecualian CMT Sukabumi (id: 85): dikecualikan hanya sebelum tanggal 2026-01-04
		$filter_cmt_kirim = "AND kbp.id_master_cmt != 63";
		$filter_cmt_setor = "AND kbp.id_master_cmt != 63";
		$filter_cmt_kirim .= " AND NOT (kbp.id_master_cmt = 85 AND DATE(kbp.create_date) < '2026-01-04')";
		$filter_cmt_setor .= " AND NOT (kbp.id_master_cmt = 85 AND DATE(kbp.create_date) < '2026-01-04')";

		// Filter tahun produksi: hanya tahun sekarang (20262027) atau n+1 (>= 20262027)
		$filter_tahun = "AND p.tahun >= 20262027";

		// KIRIM: Bulk query for idjenis and nama_jenis_po
		$kirim_jenis = [];
		$kirim_nama = [];
		$sql_kirim = "
		SELECT 
			sub.idjenis, 
			sub.nama_jenis_po, 
			COALESCE(SUM(sub.qty_tot_pcs), 0) as total_qty, 
			COUNT(DISTINCT sub.idpo) as total_po
		FROM (
			SELECT 
				mjp.idjenis, 
				mjp.nama_jenis_po, 
				kbp.idpo, 
				MAX(kbp.qty_tot_pcs) as qty_tot_pcs 
			FROM kelolapo_kirim_setor kbp 
			JOIN produksi_po p ON p.id_produksi_po=kbp.idpo 
			JOIN master_jenis_po mjp ON mjp.nama_jenis_po=p.nama_po 
			WHERE kbp.kategori_cmt='JAHIT' 
			AND kbp.progress='KIRIM' 
			AND kbp.hapus=0 
			AND mjp.tampil=1 
			$filter_cmt_kirim
			$filter_tahun
			AND DATE(kbp.create_date) BETWEEN '$tanggal1' AND '$tanggal2' 
			GROUP BY mjp.idjenis, mjp.nama_jenis_po, kbp.idpo
		) sub 
		GROUP BY sub.idjenis, sub.nama_jenis_po
		";
		$res_kirim = $this->db->query($sql_kirim)->result_array();
		foreach($res_kirim as $r) {
			if(!isset($kirim_jenis[$r['idjenis']])) {
				$kirim_jenis[$r['idjenis']] = ['qty' => 0, 'po' => 0];
			}
			$kirim_jenis[$r['idjenis']]['qty'] += $r['total_qty'];
			$kirim_jenis[$r['idjenis']]['po'] += $r['total_po'];
			
			$kirim_nama[$r['nama_jenis_po']] = [
				'qty' => $r['total_qty'],
				'po' => $r['total_po']
			];
		}

		// SETOR: Bulk query for idjenis and nama_jenis_po
		$setor_jenis = [];
		$setor_nama = [];
		$sql_setor = "
		SELECT 
			sub.idjenis, 
			sub.nama_jenis_po, 
			COALESCE(SUM(sub.qty_tot_pcs), 0) as total_qty, 
			COUNT(DISTINCT sub.idpo) as total_po
		FROM (
			SELECT 
				mjp.idjenis, 
				mjp.nama_jenis_po, 
				kbp.idpo, 
				MAX(kbp.qty_tot_pcs) as qty_tot_pcs 
			FROM kelolapo_kirim_setor kbp 
			JOIN produksi_po p ON p.id_produksi_po=kbp.idpo 
			JOIN master_jenis_po mjp ON mjp.nama_jenis_po=p.nama_po 
			WHERE kbp.kategori_cmt='JAHIT' 
			AND kbp.progress='SETOR' 
			AND kbp.hapus=0 
			AND mjp.tampil=1 
			$filter_cmt_setor
			$filter_tahun
			AND DATE(kbp.create_date) BETWEEN '$tanggal1' AND '$tanggal2' 
			GROUP BY mjp.idjenis, mjp.nama_jenis_po, kbp.idpo
		) sub 
		GROUP BY sub.idjenis, sub.nama_jenis_po
		";
		$res_setor = $this->db->query($sql_setor)->result_array();
		foreach($res_setor as $r) {
			if(!isset($setor_jenis[$r['idjenis']])) {
				$setor_jenis[$r['idjenis']] = ['qty' => 0, 'po' => 0];
			}
			$setor_jenis[$r['idjenis']]['qty'] += $r['total_qty'];
			$setor_jenis[$r['idjenis']]['po'] += $r['total_po'];
			
			$setor_nama[$r['nama_jenis_po']] = [
				'qty' => $r['total_qty'],
				'po' => $r['total_po']
			];
		}
		
		$i=1;
		foreach($arpo as $arp){
			$qty = isset($kirim_jenis[$arp['id']]) ? $kirim_jenis[$arp['id']]['qty'] : 0;
			$qtysetor = isset($setor_jenis[$arp['id']]) ? $setor_jenis[$arp['id']]['qty'] : 0;
			$ckirim = isset($kirim_jenis[$arp['id']]) ? $kirim_jenis[$arp['id']]['po'] : 0;
			$csetor = isset($setor_jenis[$arp['id']]) ? $setor_jenis[$arp['id']]['po'] : 0;
			$data['rekap'][]=array(
				'no'=>$i,
				'id'=>$arp['id'],
				'type'=>$arp['type'],
				'countkirim'=>$ckirim,
				'qtykirimdz'=>($qty/12),
				'qtykirimpcs'=>($qty),
				'countsetor'=>$csetor,
				'qtysetordz'=>($qtysetor/12),
				'qtysetorpcs'=>($qtysetor),
				'keterangan'=>'PO Beredar : '.($ckirim-$csetor),
			);
			$i++;
		}

		// kemeja
		$kemeja=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>1));
		$nok=1;
		foreach($kemeja as $k){
			$qty = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['qty'] : 0;
			$qtysetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['qty'] : 0;
			$ckirim = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['po'] : 0;
			$csetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['po'] : 0;
			$data['rekapkemeja'][]=array(
				'no'=>$nok++,
				'id'=>1,
				'type'=>$k['nama_jenis_po'],
				'countkirim'=>$ckirim,
				'qtykirimdz'=>($qty/12),
				'qtykirimpcs'=>($qty),
				'countsetor'=>$csetor,
				'qtysetordz'=>($qtysetor/12),
				'qtysetorpcs'=>($qtysetor),
				'keterangan'=>'PO Beredar : '.($ckirim-$csetor),
			);
		}
		
		// kaos 
		$kaos=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>2));
		$nokaos=1;
		foreach($kaos as $k){
			$qty = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['qty'] : 0;
			$qtysetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['qty'] : 0;
			$ckirim = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['po'] : 0;
			$csetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['po'] : 0;
			$data['rekapkaos'][]=array(
				'no'=>$nokaos++,
				'id'=>2,
				'type'=>$k['nama_jenis_po'],
				'countkirim'=>$ckirim,
				'qtykirimdz'=>($qty/12),
				'qtykirimpcs'=>($qty),
				'countsetor'=>$csetor,
				'qtysetordz'=>($qtysetor/12),
				'qtysetorpcs'=>($qtysetor),
				'keterangan'=>'PO Beredar : '.($ckirim-$csetor),
			);
		}

		// celana
		$celana=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>3));
		$nocelana=1;
		foreach($celana as $k){
			$qty = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['qty'] : 0;
			$qtysetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['qty'] : 0;
			$ckirim = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['po'] : 0;
			$csetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['po'] : 0;
			$data['rekapcelana'][]=array(
				'no'=>$nocelana++,
				'id'=>3,
				'type'=>$k['nama_jenis_po'],
				'countkirim'=>$ckirim,
				'qtykirimdz'=>($qty/12),
				'qtykirimpcs'=>($qty),
				'countsetor'=>$csetor,
				'qtysetordz'=>($qtysetor/12),
				'qtysetorpcs'=>($qtysetor),
				'keterangan'=>'PO Beredar : '.($ckirim-$csetor),
			);
		}

		// seragam & tambahan
		foreach(array('rekapseragam'=>4,'rekaptambahan'=>5) as $key=>$idj){
			$data[$key]=[];
			$list=$this->GlobalModel->Getdata('master_jenis_po',array('status'=>1,'idjenis'=>$idj));
			$no=1;
			foreach($list as $k){
				$qty = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['qty'] : 0;
				$qtysetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['qty'] : 0;
				$ckirim = isset($kirim_nama[$k['nama_jenis_po']]) ? $kirim_nama[$k['nama_jenis_po']]['po'] : 0;
				$csetor = isset($setor_nama[$k['nama_jenis_po']]) ? $setor_nama[$k['nama_jenis_po']]['po'] : 0;
				$data[$key][]=array(
					'no'=>$no++,
					'id'=>$idj,
					'type'=>$k['nama_jenis_po'],
					'countkirim'=>$ckirim,
					'qtykirimdz'=>($qty/12),
					'qtykirimpcs'=>($qty),
					'countsetor'=>$csetor,
					'qtysetordz'=>($qtysetor/12),
					'qtysetorpcs'=>($qtysetor),
					'keterangan'=>'PO Beredar : '.($ckirim-$csetor),
				);
			}
		}

		// adjustment
		$this->load->model('AdjustModel');
		$adjustment=[];
		$filter_adj=array(
			'tampil'=>1,
			'hapus'=>0,
		);
		$adjustment=$this->AdjustModel->adjust_kirimsetorcmt($filter_adj);
		$data['adjustment'] = $adjustment;

		if(isset($get['excel'])){
			$this->load->view($this->page.'kirimsetorcmt_excel',$data);
		}else{
			$data['page']=$this->page.'kirimsetorcmt';
			$this->load->view($this->layout.'main',$data);
		}
		
	}


		public function kirimgudang() {
		$data=[];
		$data['title']='Monitoring Kirim Gudang';
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("first day of previous month"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d',strtotime('last day of this month'));
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
    	$j=1;
		$pdz=0;
		$ppcs=0;
		$jmlpo=0;
		$arpo=array(
			array('type'=>'Kemeja','id'=>1),
			array('type'=>'Kaos','id'=>2),
			array('type'=>'Celana','id'=>3),
			array('type'=>'Seragam','id'=>4),
			array('type'=>'Tambahan','id'=>5),
		);
		
		$i=1;
		$qty=0;
		$qtysetor=0;
		$ckirim=0;
		$csetor=0;
		foreach($arpo as $arp){
			$res = $this->ReportModel->get_monitoring_kirimgudang_stat($arp['id'],$tanggal1,$tanggal2);
			$data['rekap'][]=array(
				'no'=>$i,
				'id'=>$arp['id'],
				'type'=>$arp['type'],
				'po'=>$res->po,
				'dz'=>$res->pcs/12,
				'pcs'=>$res->pcs,
				'total'=>$res->total,
			);
			$i++;
		}
		//pre($data['rekap']);
		// kemeja
		$kemeja=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>1));
		$nok=1;
		foreach($kemeja as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudang_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapkemeja'][]=array(
				'no'=>$nok++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}

		//pre($data['rekapkemeja']);

		
		
		// kaos 
		$kaos=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>2));
		$nokaos=1;
		foreach($kaos as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudang_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapkaos'][]=array(
				'no'=>$nokaos++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}

		// celana
		$celana=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>3));
		$nocelana=1;
		$data['rekapcelana']=array();
		foreach($celana as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudang_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapcelana'][]=array(
				'no'=>$nocelana++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}

		// seragam & tambahan
		foreach(array('rekapseragam'=>4,'rekaptambahan'=>5) as $key=>$idj){
			$data[$key]=array();
			$list=$this->GlobalModel->Getdata('master_jenis_po',array('tampil'=>1,'status'=>1,'idjenis'=>$idj));
			$no=1;
			foreach($list as $k){
				$res_det = $this->ReportModel->get_monitoring_kirimgudang_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
				$data[$key][]=array(
					'no'=>$no++,
					'id'=>$k['id_jenis_po'],
					'type'=>$k['nama_jenis_po'],
					'po'=>$res_det->po*$k['perkalian'],
					'dz'=>$res_det->pcs/12,
					'pcs'=>$res_det->pcs,
					'total'=>$res_det->total,
					'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
					'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
				);
			}
		}

		//adjustment
		$this->load->model('AdjustModel');
		$adjustment=[];
		$filter_adj=array(
			'tampil'=>1,
			'hapus'=>0,
		);
		$adjustment=$this->AdjustModel->kirimgudang($filter_adj);
		$data['adjustment'] = $adjustment;
		$data['adjustment_detail']=[];
		$adjustment_detail=$this->AdjustModel->kirimgudang_detail($filter_adj);
		$data['adjustment_detail'] = $adjustment_detail;

		if(isset($get['excel'])){
			$data['page']=$this->page.'kirimgudang';
			$this->load->view($this->page.'kirimgudang_excel',$data);
		}else if(isset($get['pdf'])){
			$this->load->library('pdfgenerator');
			$html = $this->load->view($this->page.'kirimgudang_pdf',$data,true);
			$this->pdfgenerator->generate($html, 'Monitoring_Kirim_Gudang', 'A4', 'landscape');
		}else{
			$data['page']=$this->page.'kirimgudang';
			$this->load->view($this->layout.'main',$data);
		}
	}


		public function penjualan() {
		$data=[];
		$data['title']='Monitoring Penjualan Langsung & Online  ';
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("first day of previous month"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d',strtotime('last day of this month'));
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
    	$j=1;
		$pdz=0;
		$ppcs=0;
		$jmlpo=0;
		$arpo=array(
			array('type'=>'Kemeja','id'=>1),
			array('type'=>'Kaos','id'=>2),
			array('type'=>'Celana' ,'id'=>3),
		);
		
		$i=1;
		$qty=0;
		$qtysetor=0;
		$ckirim=0;
		$csetor=0;
		foreach($arpo as $arp){
			$res = $this->ReportModel->get_monitoring_kirimgudangLangsung_stat($arp['id'],$tanggal1,$tanggal2);
			$data['rekap'][]=array(
				'no'=>$i,
				'id'=>$arp['id'],
				'type'=>$arp['type'],
				'po'=>$res->po,
				'dz'=>$res->pcs/12,
				'pcs'=>$res->pcs,
				'total'=>$res->total,
			);
			$i++;
		}
		//pre($data['rekap']);
		// kemeja
		$kemeja=$this->GlobalModel->Getdata('master_jenis_po',array('online'=>'ya','status'=>1,'idjenis'=>1));
		$nok=1;
		foreach($kemeja as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudangLangsung_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapkemeja'][]=array(
				'no'=>$nok++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}

		//pre($data['rekapkemeja']);

		
		
		// kaos 
		$kaos=$this->GlobalModel->Getdata('master_jenis_po',array('online'=>'ya','status'=>1,'idjenis'=>2));
		$nokaos=1;
		foreach($kaos as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudangLangsung_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapkaos'][]=array(
				'no'=>$nokaos++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}

		// celana
		$celana=$this->GlobalModel->Getdata('master_jenis_po',array('online'=>'ya','status'=>1,'idjenis'=>3));
		$nocelana=1;
		foreach($celana as $k){
			$res_det = $this->ReportModel->get_monitoring_kirimgudangLangsung_stat_detail($k['nama_jenis_po'],$k['id_jenis_po'],$tanggal1,$tanggal2);
			$data['rekapcelana'][]=array(
				'no'=>$nocelana++,
				'id'=>$k['id_jenis_po'],
				'type'=>$k['nama_jenis_po'],
				'po'=>$res_det->po*$k['perkalian'],
				'dz'=>$res_det->pcs/12,
				'pcs'=>$res_det->pcs,
				'total'=>$res_det->total,
				'hppdz'=>($res_det->pcs>0)?( $res_det->total / ($res_det->pcs/12) ):0,
				'hpppcs'=>($res_det->pcs>0)?($res_det->total/$res_det->pcs):0,
			);
		}


		//adjustment
		$this->load->model('AdjustModel');
		$adjustment=[];
		$filter_adj=array(
			'tampil'=>1,
			'hapus'=>0,
		);
		$adjustment=$this->AdjustModel->kirimgudang($filter_adj);
		$data['adjustment'] = $adjustment;
		$data['adjustment_detail']=[];
		$adjustment_detail=$this->AdjustModel->kirimgudang_detail($filter_adj);
		$data['adjustment_detail'] = $adjustment_detail;

		if(isset($get['excel'])){
			$data['page']=$this->page.'kirimgudang';
			$this->load->view($this->page.'kirimgudang_excel',$data);
		}else{
			$data['page']=$this->page.'penjualan';
			$this->load->view($this->layout.'main',$data);
		}
	}


	public function bahanmasuk()
	{
		// jenis 1 bahan, 2 alat-alat
		$data=array();
		$data['title']='Monitoring Bahan Masuk';
		$data['url']=BASEURL.'Gudang/penerimaanitem';
		$data['tambah']=BASEURL.'Gudang/penerimaanitemadd';
		$data['items']=array();
		$setujui=0;
		if(isset($user['id_user'])){
			$data['setujui']=akses($user['id_user'],3);
		}
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("-30 days"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d');
		}
		if(isset($get['cat'])){
			$cat=$get['cat'];
		}else{
			$cat=null;
		}
		if(isset($get['supplier'])){
			$sups=$get['supplier'];
		}else{
			$sups=null;
		}
		$sql='SELECT a.* FROM penerimaan_item a 
			LEFT JOIN master_supplier b ON b.id=a.supplier
			WHERE a.hapus=0 ';

		if(!empty($tanggal1)){
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		if(!empty($cat)){
			$sql.=" AND a.jenis='".$cat."' ";
		}

		if(!empty($sups)){
			$sql.=" AND a.supplier='".$sups."' ";
		}

		if(!empty($cat) OR empty(!$sups)){
			
		}else{
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		$sql.=" AND is_supplier_bahan=1 ";
		$sql.=" ORDER BY a.id DESC";
		$resutls = $this->GlobalModel->queryManual($sql);
		$data['supplier']=$this->GlobalModel->getData('master_supplier',array('hapus'=>0,'is_supplier_bahan'=>1));
		$data['n']=1;
		foreach($resutls as $result){
			$action=array();
			// $action[]=array(
			// 	'text'=>'Detail',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail/'.$result['id'],
			// );

			// $action[]=array(
			// 	'text'=>'Ajukan Perubahan harga',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail_ubahharga/'.$result['id'],
			// );


			$supplier=$this->GlobalModel->getDataRow('master_supplier',array('id'=>$result['supplier']));
			$products=$this->GlobalModel->getData('penerimaan_item_detail',array('hapus'=>0,'penerimaan_item_id'=>$result['id']));
			$data['items'][]=array(
				'id'=>$result['id'],
				'tanggal'=>date('d-m-Y',strtotime($result['tanggal'])),
				'nosj'=>$result['nosj'],
				'keterangan'=>$result['keterangan'],
				'supplier'=>empty($supplier)?'':$supplier['nama'],
				'jenis'=>$result['jenis'],
				'tipepembayaran'=>$result['tipepembayaran'],
				'total'	=> $this->total($result['id']),
				'action'=>$action,
				'prods'=>$products,
			);
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
		$data['cat']=$cat;
		$data['suppliers_id']=$sups;
		if(isset($get['excel'])){
			$this->load->view('gudang/penerimaanitem/excel',$data);
		}else{
			$data['page']='gudang/penerimaanitem/monitoringbahan';
			$this->load->view('newtheme/page/main',$data);
		}

	}

	function total($id){
		$hasil =0;


		return $hasil;
	}

	public function plastik()
	{
		// jenis 1 bahan, 2 alat-alat
		$data=array();
		$data['title']='Monitoring Bahan Masuk';
		$data['url']=BASEURL.'Gudang/penerimaanitem';
		$data['tambah']=BASEURL.'Gudang/penerimaanitemadd';
		$data['items']=array();
		$setujui=0;
		if(isset($user['id_user'])){
			$data['setujui']=akses($user['id_user'],3);
		}
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("-30 days"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d');
		}
		if(isset($get['cat'])){
			$cat=$get['cat'];
		}else{
			$cat=null;
		}
		if(isset($get['supplier'])){
			$sups=$get['supplier'];
		}else{
			$sups=26;
		}
		$sql='SELECT a.* FROM penerimaan_item a 
			LEFT JOIN master_supplier b ON b.id=a.supplier
			WHERE a.hapus=0 ';

		if(!empty($tanggal1)){
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		if(!empty($cat)){
			$sql.=" AND a.jenis='".$cat."' ";
		}

		if(!empty($sups)){
			$sql.=" AND a.supplier='".$sups."' ";
		}

		if(!empty($cat) OR empty(!$sups)){
			
		}else{
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		// $sql.=" AND is_supplier_bahan=1 ";
		$sql.=" ORDER BY a.id DESC";
		$resutls = $this->GlobalModel->queryManual($sql);
		$data['supplier']=$this->GlobalModel->getData('master_supplier',array('hapus'=>0,'id'=>26));
		$data['n']=1;
		foreach($resutls as $result){
			$action=array();
			// $action[]=array(
			// 	'text'=>'Detail',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail/'.$result['id'],
			// );

			// $action[]=array(
			// 	'text'=>'Ajukan Perubahan harga',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail_ubahharga/'.$result['id'],
			// );


			$supplier=$this->GlobalModel->getDataRow('master_supplier',array('id'=>$result['supplier']));
			$products=$this->GlobalModel->getData('penerimaan_item_detail',array('hapus'=>0,'penerimaan_item_id'=>$result['id']));
			$data['items'][]=array(
				'id'=>$result['id'],
				'tanggal'=>date('d-m-Y',strtotime($result['tanggal'])),
				'nosj'=>$result['nosj'],
				'keterangan'=>$result['keterangan'],
				'supplier'=>empty($supplier)?'':$supplier['nama'],
				'jenis'=>$result['jenis'],
				'tipepembayaran'=>$result['tipepembayaran'],
				'total'	=> $this->total($result['id']),
				'action'=>$action,
				'prods'=>$products,
			);
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
		$data['cat']=$cat;
		$data['suppliers_id']=$sups;
		if(isset($get['excel'])){
			$this->load->view('gudang/penerimaanitem/excel',$data);
		}else{
			$data['page']='gudang/penerimaanitem/monitoringbahan';
			$this->load->view('newtheme/page/main',$data);
		}

	}

	public function hangtag()
	{
		// jenis 1 bahan, 2 alat-alat
		$data=array();
		$data['title']='Monitoring Bahan Masuk';
		$data['url']=BASEURL.'Gudang/penerimaanitem';
		$data['tambah']=BASEURL.'Gudang/penerimaanitemadd';
		$data['items']=array();
		$setujui=0;
		if(isset($user['id_user'])){
			$data['setujui']=akses($user['id_user'],3);
		}
		$get=$this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("-30 days"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d');
		}
		if(isset($get['cat'])){
			$cat=$get['cat'];
		}else{
			$cat=null;
		}
		if(isset($get['supplier'])){
			$sups=$get['supplier'];
		}else{
			$sups=17;
		}
		$sql='SELECT a.* FROM penerimaan_item a 
			LEFT JOIN master_supplier b ON b.id=a.supplier
			WHERE a.hapus=0 ';

		if(!empty($tanggal1)){
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		if(!empty($cat)){
			$sql.=" AND a.jenis='".$cat."' ";
		}

		if(!empty($sups)){
			$sql.=" AND a.supplier='".$sups."' ";
		}

		if(!empty($cat) OR empty(!$sups)){
			
		}else{
			$sql.=" AND date(a.tanggal) BETWEEN '".$tanggal1."' AND '".$tanggal2."' ";
		}
		// $sql.=" AND is_supplier_bahan=1 ";
		$sql.=" ORDER BY a.id DESC";
		$resutls = $this->GlobalModel->queryManual($sql);
		$data['supplier']=$this->GlobalModel->getData('master_supplier',array('hapus'=>0,'id'=>17));
		$data['n']=1;
		foreach($resutls as $result){
			$action=array();
			// $action[]=array(
			// 	'text'=>'Detail',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail/'.$result['id'],
			// );

			// $action[]=array(
			// 	'text'=>'Ajukan Perubahan harga',
			// 	'href'=>BASEURL.'Gudang/penerimaanitemdetail_ubahharga/'.$result['id'],
			// );


			$supplier=$this->GlobalModel->getDataRow('master_supplier',array('id'=>$result['supplier']));
			$products=$this->GlobalModel->getData('penerimaan_item_detail',array('hapus'=>0,'penerimaan_item_id'=>$result['id']));
			$data['items'][]=array(
				'id'=>$result['id'],
				'tanggal'=>date('d-m-Y',strtotime($result['tanggal'])),
				'nosj'=>$result['nosj'],
				'keterangan'=>$result['keterangan'],
				'supplier'=>empty($supplier)?'':$supplier['nama'],
				'jenis'=>$result['jenis'],
				'tipepembayaran'=>$result['tipepembayaran'],
				'total'	=> $this->total($result['id']),
				'action'=>$action,
				'prods'=>$products,
			);
		}
		$data['tanggal1']=$tanggal1;
		$data['tanggal2']=$tanggal2;
		$data['cat']=$cat;
		$data['suppliers_id']=$sups;
		if(isset($get['excel'])){
			$this->load->view('gudang/penerimaanitem/excel',$data);
		}else{
			$data['page']='gudang/penerimaanitem/monitoringbahan';
			$this->load->view('newtheme/page/main',$data);
		}

	}

	function kirimgudangjson(){
		$data =[];
		$get = $this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("-30 days"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d');
		}

		$data = $this->Report->kirimgudangjson($get['id'],$tanggal1,$tanggal2);
		echo json_encode($data);
	}

	function kirimsetorjson(){
		$data =[];
		$get = $this->input->get();
		if(isset($get['tanggal1'])){
			$tanggal1=$get['tanggal1'];
		}else{
			$tanggal1=date('Y-m-d',strtotime("-30 days"));
		}
		if(isset($get['tanggal2'])){
			$tanggal2=$get['tanggal2'];
		}else{
			$tanggal2=date('Y-m-d');
		}

		if(isset($get['proses'])){
			$proses=$get['proses'];
		}else{
			$proses=null;
		}

		$nama_po = isset($get['nama_po']) ? $get['nama_po'] : null;

		$data = $this->Report->kirimsetorjson($get['id'],$tanggal1,$tanggal2,$proses,$nama_po);
		echo json_encode($data);
	}

}