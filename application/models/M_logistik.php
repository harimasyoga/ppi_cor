<?php
class M_logistik extends CI_Model
{

	function __construct()
	{
		parent::__construct();

		date_default_timezone_set('Asia/Jakarta');
		$this->username = $this->session->userdata('username');
		$this->waktu    = date('Y-m-d H:i:s');
		$this->load->model('m_master');
	}

	function save_inv_bhn()
	{
		$status_input = $this->input->post('sts_input');
		if($status_input == 'add')
		{
			$tgl_inv       = $this->input->post('tgl_inv');
			$tanggal       = explode('-',$tgl_inv);
			$tahun         = $tanggal[0];
			$bulan         = $tanggal[1];
			
			$c_no_inv    = $this->m_fungsi->urut_transaksi('INV_BHN');
			$m_no_inv    = $c_no_inv.'/INV/BHN/'.$bulan.'/'.$tahun;

			$data_header = array(
				'no_inv_bhn'    => $m_no_inv,
				'tgl_inv_bhn'   => $this->input->post('tgl_inv'),
				'id_stok_d'   	=> $this->input->post('id_stok_d'),
				'no_stok'   	=> $this->input->post('no_stok'),
				'id_hub'        => $this->input->post('id_hub'),
				'ket'           => $this->input->post('ket'),
				'qty'           => str_replace('.','',$this->input->post('qty')), 
				'nominal'       => str_replace('.','',$this->input->post('nom')),
				'total_bayar'   => str_replace('.','',$this->input->post('total_bayar')),
				'acc_owner'     => 'N',
				
			);

			$result_header = $this->db->insert('invoice_bhn', $data_header);

			return $result_header;
			
		}else{
			
			$no_inv_bhn    = $this->input->post('no_inv_bhn');

			$data_header = array(
				'no_inv_bhn'    => $no_inv_bhn,
				'tgl_inv_bhn'   => $this->input->post('tgl_inv'),
				'id_stok_d'   	=> $this->input->post('id_stok_d'),
				'no_stok'   	=> $this->input->post('no_stok'),
				'id_hub'        => $this->input->post('id_hub'),
				'ket'           => $this->input->post('ket'),
				'qty'           => str_replace('.','',$this->input->post('qty')), 
				'nominal'       => str_replace('.','',$this->input->post('nom')),
				'total_bayar'   => str_replace('.','',$this->input->post('total_bayar')),
				'acc_owner'     => 'N',
			);

			$this->db->where('id_inv_bhn', $this->input->post('id_inv_bhn'));
			$result_header = $this->db->update('invoice_bhn', $data_header);
			return $result_header;
		}
		
	}

	function verif_inv_bhn()
	{
		$no_inv       = $this->input->post('no_inv');
		$acc          = $this->input->post('acc');
		$app          = "";
		
		$data_bhn   = $this->db->query("SELECT*from invoice_bhn a
		join m_hub b on a.id_hub=b.id_hub
		WHERE no_inv_bhn='$no_inv'
		order by tgl_inv_bhn desc, id_inv_bhn
		")->row();

		// KHUSUS ADMIN //
		if ( in_array($this->session->userdata('level'), ['Admin','Owner','Pembayaran']) ) 
		{
			if($acc=='N')
			{
				$total_bayar = $data_bhn->qty*$data_bhn->nominal;

				add_jurnal($data_bhn->id_hub,$data_bhn->tgl_inv_bhn, $no_inv,'1.01.06','Persediaan Bahan Baku', $total_bayar, 0);

				add_jurnal($data_bhn->id_hub,$data_bhn->tgl_inv_bhn, $no_inv,'2.01.01','Hutang Usaha', 0,$total_bayar);
				
				$this->db->set("acc_owner", 'Y');
			}else{
				
				// delete jurnal pendapatan
				del_jurnal( $no_inv );

				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("no_inv_bhn",$no_inv);
			$valid = $this->db->update("invoice_bhn");

		} else {
			
			$valid = false;

		}

		return $valid;
	}
	
	function save_inv_beli()
	{
		$status_input = $this->input->post('sts_input');
		if($status_input == 'add')
		{
			$id_hub        = $this->input->post('id_hub');
			$diskon        = $this->input->post('diskon');
			$pajak         = $this->input->post('pajak');
			
			$tgl_inv       = $this->input->post('tgl_inv');
			$tanggal       = explode('-',$tgl_inv);
			$tahun         = $tanggal[0];
			$bulan         = $tanggal[1];
			
			if($pajak=='PPN')
			{
				$c_no_inv_kd='INV/PA/';
			}else{
				$c_no_inv_kd='INV/PB/';
			}

			$c_no_inv    = $this->m_fungsi->urut_transaksi('INV_BELI_'.$pajak);
			$m_no_inv    = $c_no_inv_kd.''.$c_no_inv.'/'.$bulan.'/'.$tahun;

			$data_header = array(
				'no_inv_beli'       => $m_no_inv,
				'tgl_inv_beli'      => $this->input->post('tgl_inv'),
				'id_hub'            => $this->input->post('id_hub'),
				'id_supp'           => $this->input->post('id_supp'),
				'diskon'            => $this->input->post('diskon'),
				'pajak'             => $this->input->post('pajak'),
				'ket'               => $this->input->post('ket'),
				'acc_owner'         => 'N',
			);

			$result_header = $this->db->insert('invoice_header_beli', $data_header);
	
			// rinci

			$rowloop     = $this->input->post('bucket');
			for($loop = 0; $loop <= $rowloop; $loop++)
			{
				$data_detail = array(				
					'no_inv_beli'       => $m_no_inv,
					'transaksi'     	=> $this->input->post('transaksi['.$loop.']'),
					'jns_beban'     	=> $this->input->post('jns_beban['.$loop.']'),
					'nominal'     		=> str_replace('.','',$this->input->post('nominal['.$loop.']')),
				);

				$result_detail = $this->db->insert('invoice_detail_beli', $data_detail);

			}		

			return $result_detail;
			
		}else{
			
			$no_inv_beli    = $this->input->post('no_inv_beli');

			$data_header = array(
				'no_inv_beli'       => $no_inv_beli,
				'tgl_inv_beli'      => $this->input->post('tgl_inv'),
				'id_hub'            => $this->input->post('id_hub'),
				'id_supp'           => $this->input->post('id_supp'),
				'diskon'            => $this->input->post('diskon'),
				'pajak'             => $this->input->post('pajak'),
				'ket'               => $this->input->post('ket'),
				'acc_owner'         => 'N',
			);

			$this->db->where('id_header_beli', $this->input->post('id_header_beli'));
			$result_header = $this->db->update('invoice_header_beli', $data_header);
	
			// delete rinci
			$del_detail = $this->db->query("DELETE FROM invoice_detail_beli where no_inv_beli='$no_inv_beli' ");

			// rinci
			if($del_detail)
			{
				$rowloop     = $this->input->post('bucket');
				for($loop = 0; $loop <= $rowloop; $loop++)
				{
					if($this->input->post('transaksi['.$loop.']'))
					{

						$data_detail = array(				
							'no_inv_beli'       => $this->input->post('no_inv_beli'),
							'transaksi'     	=> $this->input->post('transaksi['.$loop.']'),
							'jns_beban'     	=> $this->input->post('jns_beban['.$loop.']'),
							'nominal'     		=> str_replace('.','',$this->input->post('nominal['.$loop.']')),
						);
		
						$result_detail = $this->db->insert('invoice_detail_beli', $data_detail);
					}
				}		
				return $result_detail;
			}
			
		}
		
	}

	function batal_inv_beli()
	{
		$id       = $this->input->post('id');
		$app      = "";

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{

			$this->db->set("acc_admin", 'N');
			$this->db->set("acc_owner", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "karina") 
		{
			$this->db->set("acc_admin", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		} else {
	
			$this->db->set("acc_owner", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		}

		return $valid;
	}

	function verif_inv_beli()
	{
		$no_inv       = $this->input->post('no_inv');
		$acc          = $this->input->post('acc');
		$app          = "";
		
			$cek_detail   = $this->db->query("SELECT*FROM invoice_header_beli a
			join invoice_detail_beli b on a.no_inv_beli=b.no_inv_beli
			join m_hub c ON a.id_hub=c.id_hub
			join m_supp d ON a.id_supp=d.id_supp
			join 
			(SELECT*FROM(
						select kd_akun as kd,nm_akun as nm,jenis,dk from m_kode_akun
						union all
						select concat(kd_akun,'.',kd_kelompok) as kd,nm_kelompok as nm,jenis,dk from m_kode_kelompok
						union all
						select concat(kd_akun,'.',kd_kelompok,'.',kd_jenis) as kd,nm_jenis as nm,jenis,dk from m_kode_jenis
						union all
						select concat(kd_akun,'.',kd_kelompok,'.',kd_jenis,'.',kd_rinci) as kd,nm_rinci as nm,jenis,dk from m_kode_rinci
						)b )e
			ON b.jns_beban=e.kd
			where b.no_inv_beli='$no_inv'
			")->result();

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{
			if($acc=='N')
			{				
				foreach ( $cek_detail as $row ) 
				{
					add_jurnal($row->id_hub,$row->tgl_inv_beli, $no_inv,$row->jns_beban,$row->nm, $row->nominal, 0);
					add_jurnal($row->id_hub,$row->tgl_inv_beli, $no_inv,'2.01.01','Hutang Usaha', 0,$row->nominal);
					
				}
				$this->db->set("acc_owner", 'Y');
			}else{
				
				foreach ( $cek_detail as $row ) 
				{
					// delete jurnal pendapatan
					del_jurnal( $no_inv );

				}
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("no_inv_beli",$no_inv);
			$valid = $this->db->update("invoice_header_beli");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "bumagda") 
		{
			if($acc=='N')
			{
				foreach ( $cek_detail as $row ) 
				{
					// jurnal
					add_jurnal($row->id_hub,$row->tgl_inv_beli, $no_inv,$row->jns_beban,$row->nm, $row->nominal, 0);
					add_jurnal($row->id_hub,$row->tgl_inv_beli, $no_inv,'2.01.01','Hutang Usaha', 0,$row->nominal);
				}

				$this->db->set("acc_owner", 'Y');
			}else{

				foreach ( $cek_detail as $row ) 
				{
					
					// delete jurnal
					del_jurnal( $no_inv );
						
				}
				
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("no_inv_beli",$no_inv);
			$valid = $this->db->update("invoice_header_beli");

		} else {
			
			$valid = false;

		}

		return $valid;
	}
	
	function save_invoice()
	{
		$cek_inv        = $this->input->post('cek_inv');
		$c_no_inv_tgl   = $this->input->post('no_inv_tgl');

		$type           = $this->input->post('type_po');
		$pajak          = $this->input->post('pajak');
		$tgl_inv        = $this->input->post('tgl_inv');
		$tanggal        = explode('-',$tgl_inv);
		$tahun          = $tanggal[0];

		($type=='roll')? $type_ok=$type : $type_ok='SHEET_BOX';
		
		($pajak=='nonppn')? $pajak_ok='non' : $pajak_ok='ppn';
		$c_no_inv_kd   = $this->input->post('no_inv_kd');

		if($cek_inv=='revisi')
		{
			$c_no_inv    = $this->input->post('no_inv');
			$m_no_inv    = $c_no_inv_kd.''.$c_no_inv.''.$c_no_inv_tgl;
		}else{
			$c_no_inv    = $this->m_fungsi->tampil_no_urut($type_ok.'_'.$pajak_ok.'_'.$tahun);
			$m_no_inv    = $c_no_inv_kd.''.$c_no_inv.''.$c_no_inv_tgl;
		}

		$data_header = array(
			'no_invoice'         => $m_no_inv,
			'type'               => $this->input->post('type_po'),
			'cek_inv'    		 => $cek_inv,
			'tgl_invoice'        => $this->input->post('tgl_inv'),
			'tgl_sj'             => $this->input->post('tgl_sj'),
			'pajak'              => $this->input->post('pajak'),
			'inc_exc'            => $this->input->post('inc_exc'),
			'tgl_jatuh_tempo'    => $this->input->post('tgl_tempo'),
			'id_perusahaan'      => $this->input->post('id_perusahaan'),
			'kepada'             => $this->input->post('kpd'),
			'nm_perusahaan'      => $this->input->post('nm_perusahaan'),
			'alamat_perusahaan'  => $this->input->post('alamat_perusahaan'),
			'bank'  			 => $this->input->post('bank'),
			'acc_admin'          => 'Y',
			'add_user'           => $this->username,
			'add_time'           => date("Y:m:d H:i:s"),
			'cek_global'         => date("Y:m:d H:i:s"),
		);
	
		$result_header = $this->db->insert('invoice_header', $data_header);
		// CEK DRAFT
		if($result_header){
			$this->db->insert('invoice_draft_header', $data_header);
		}

		$db2              = $this->load->database('database_simroll', TRUE);
		$tgl_sj           = $this->input->post('tgl_sj');
		$id_perusahaan    = $this->input->post('id_perusahaan');

		if ($type == 'roll'){
			$query = $db2->query("SELECT c.nm_perusahaan,a.id_pl,b.id,a.nm_ker,a.g_label,a.width,COUNT(a.roll) AS qty,SUM(weight)-SUM(seset) AS weight,b.no_po,b.no_po_sj,b.no_surat
			FROM m_timbangan a 
			INNER JOIN pl b ON a.id_pl = b.id 
			LEFT JOIN m_perusahaan c ON b.id_perusahaan=c.id
			WHERE b.no_pl_inv = '0' AND b.tgl='$tgl_sj' AND b.id_perusahaan='$id_perusahaan'
			GROUP BY b.no_po,a.nm_ker,a.g_label,a.width 
			ORDER BY a.g_label,b.no_surat,b.no_po,a.nm_ker DESC,a.g_label,a.width ")->result();

			$no = 1;
			foreach ( $query as $row ) {
				$cek = $this->input->post('aksi['.$no.']');
				if($cek == 1)
				{
					$harga_ok    = $this->input->post('hrg['.$no.']');
					$harga_inc   = $this->input->post('inc['.$no.']');
					$harga_inc1  = str_replace('.','',$harga_inc);
					$hasil_ok    = $this->input->post('hasil['.$no.']');
					$id_pl_roll  = $this->input->post('id_pl_roll['.$no.']');
					$data = [					
						'no_invoice'   => $m_no_inv,
						'type'         => $type,
						'no_surat'     => $this->input->post('no_surat['.$no.']'),
						'nm_ker'       => $this->input->post('nm_ker['.$no.']'),
						'g_label'      => $this->input->post('g_label['.$no.']'),
						'width'        => $this->input->post('width['.$no.']'),
						'qty'          => $this->input->post('qty['.$no.']'),
						'retur_qty'    => str_replace('.','',$this->input->post('retur_qty['.$no.']')),
						'id_pl'        => $id_pl_roll,
						'harga'        => str_replace('.','',$harga_ok),
						'include'      => str_replace('.','.',$harga_inc1),
						'weight'       => $this->input->post('weight['.$no.']'),
						'seset'        => $this->input->post('seset['.$no.']'),
						'hasil'        => str_replace('.','',$hasil_ok),
						'no_po'        => $this->input->post('no_po['.$no.']'),
					];
					$db2->query("UPDATE pl set no_pl_inv = 1 where id ='$id_pl_roll'");
					$result_rinci   = $this->db->insert("invoice_detail", $data);
					// CEK DRAFT
					if($result_rinci){
						$this->db->insert('invoice_draft_detail', $data);
					}
				}
				$no++;
			}
		}else{
			$aksi                = $this->input->post('aksi');
			$no_surat            = $this->input->post('no_surat');
			$nm_ker              = $this->input->post('item');
			$g_label             = $this->input->post('ukuran');
			$kualitas            = $this->input->post('kualitas');
			$qty                 = $this->input->post('qty');
			$retur_qty           = $this->input->post('retur_qty');
			$no_po               = $this->input->post('no_po');
			$harga_ok            = $this->input->post('hrg');
			$harga_inc           = $this->input->post('inc');
			$hasil_ok            = $this->input->post('hasil');
			$id_pl_roll          = $this->input->post('id_pl_roll');
			$no_po               = $this->input->post('no_po');
			$id_produk_simcorr   = $this->input->post('id_produk_simcorr');

			foreach ($aksi as $no => $val) {
				if ($aksi[$no] == 1) {
					$data = [
						'no_invoice'          => $m_no_inv,
						'type'                => $type,
						'id_produk_simcorr'   => $id_produk_simcorr[$no],
						'no_surat'            => $no_surat[$no],
						'nm_ker'              => $nm_ker[$no],
						'g_label'             => $g_label[$no],
						'kualitas'            => $kualitas[$no],
						'qty'                 => $qty[$no],
						'retur_qty'           => str_replace('.','',$retur_qty[$no]),
						'id_pl'               => $id_pl_roll[$no],
						'harga'               => str_replace('.','',$harga_ok[$no]),
						'include'             => str_replace('.','',$harga_inc[$no]),
						'hasil'               => str_replace('.','',$hasil_ok[$no]),
						'no_po'               => $no_po[$no],
					];

					if ($tgl_sj >= '2024-07-01' ) {
						$this->db->query("UPDATE pl_box set no_pl_inv = 1 where id ='$id_pl_roll[$no]'");
					}else{
						$db2->query("UPDATE pl_box set no_pl_inv = 1 where id ='$id_pl_roll[$no]'");
					}
					$result_rinci   = $this->db->insert("invoice_detail", $data);
					// CEK DRAFT
					if($result_rinci){
						$this->db->insert('invoice_draft_detail', $data);
					}
				}
			}
		}

		if($result_rinci){
			$query = $this->db->query("SELECT*FROM invoice_header where no_invoice ='$m_no_inv' ")->row();
			return $query->id;
		}else{
			return 0;
		}
	}
	
	function save_byr_invoice()
	{
		$status_input = $this->input->post('sts_input');
		if($status_input == 'add')
		{
			$data_header = array(
				'id_invoice_h'   => $this->input->post('id_invoice_h'),
				'id_perusahaan'  => $this->input->post('id_perusahaan'),
				'tgl_sj'         => $this->input->post('tgl_inv'),
				'no_inv'         => $this->input->post('no_inv'),
				'tgl_inv'        => $this->input->post('tgl_inv'),
				'alasan_retur'   => $this->input->post('alasan'),
				'total_inv'      => str_replace('.','',$this->input->post('total_inv')),
				'tgl_jt'         => $this->input->post('tgl_jt'),
				'tgl_bayar'      => $this->input->post('tgl_byr'),
				'jumlah_bayar'   => str_replace('.','',$this->input->post('jml_byr')),
				'status_jt'      => $this->input->post('status_jt'),
				'status_lunas'   => $this->input->post('sts_lunas'),
				'sales'          => $this->input->post('sales'),
				'TOP'            => $this->input->post('top'),
			);
		
			$result_header = $this->db->insert('trs_bayar_inv', $data_header);
			
		}else{

			$data_header = array(
				'id_invoice_h'   => $this->input->post('id_invoice_h'),
				'id_perusahaan'  => $this->input->post('id_perusahaan'),
				'tgl_sj'         => $this->input->post('tgl_inv'),
				'no_inv'         => $this->input->post('no_inv'),
				'tgl_inv'        => $this->input->post('tgl_inv'),
				'alasan_retur'   => $this->input->post('alasan'),
				'total_inv'      => str_replace('.','',$this->input->post('total_inv')),
				'tgl_jt'         => $this->input->post('tgl_jt'),
				'tgl_bayar'      => $this->input->post('tgl_byr'),
				'jumlah_bayar'   => str_replace('.','',$this->input->post('jml_byr')),
				'status_jt'      => $this->input->post('status_jt'),
				'status_lunas'   => $this->input->post('sts_lunas'),
				'sales'          => $this->input->post('sales'),
				'TOP'            => $this->input->post('top'),
			);
		
			$this->db->where('id_bayar_inv', $this->input->post('id_byr_inv'));
			$result_header = $this->db->update('trs_bayar_inv', $data_header);
			
		}
		return $result_header;
			
	}
	
	function save_byr_invoice_beli()
	{
		$status_input = $this->input->post('sts_input');
		if($status_input == 'add')
		{
			$data_header = array(
				'id_invoice_h'   => $this->input->post('id_header_beli'),
				'no_inv_beli'    => $this->input->post('no_inv_beli'),
				'tgl_inv'        => $this->input->post('tgl_inv'),
				'total_inv'      => str_replace('.','',$this->input->post('total_inv')),
				'tgl_bayar'      => $this->input->post('tgl_byr'),
				'jumlah_bayar'   => str_replace('.','',$this->input->post('jml_byr')),
			);
		
			$result_header = $this->db->insert('trs_bayar_inv_beli', $data_header);
			
		}else{

			$data_header = array(
				'id_invoice_h'   => $this->input->post('id_header_beli'),
				'no_inv_beli'    => $this->input->post('no_inv_beli'),
				'tgl_inv'        => $this->input->post('tgl_inv'),
				'total_inv'      => str_replace('.','',$this->input->post('total_inv')),
				'tgl_bayar'      => $this->input->post('tgl_byr'),
				'jumlah_bayar'   => str_replace('.','',$this->input->post('jml_byr')),
			);
		
			$this->db->where('id_bayar_inv', $this->input->post('id_byr_inv'));
			$result_header = $this->db->update('trs_bayar_inv_beli', $data_header);
			
		}
		return $result_header;
			
	}
	
	function save_byr_bb()
	{
		$status_input   = $this->input->post('sts_input');

		$tgl_inv        = $this->input->post('tgl_byr');
		$tanggal        = explode('-',$tgl_inv);
		$tahun          = $tanggal[0];

		$c_no_byr_bb   = $this->m_fungsi->urut_transaksi('BAYAR_BB');
		$m_no_byr       = $c_no_byr_bb.'/BYR-BB'.'/'.$tahun;

		if($status_input == 'add')
		{
			$data_header = array(
				'no_bayar'        => $m_no_byr,
				'tgl_bayar'       => $this->input->post('tgl_byr'),
				'attn'            => $this->input->post('id_hub'),
				'bayar_ke'        => $this->input->post('byr_ke'),
				'jenis_produk'    => $this->input->post('jns_prod'),
				'jenis_bayar'     => $this->input->post('jns_byr'),
				'jumlah_bayar'    => str_replace('.','',$this->input->post('jml_byr')),
				'bank'            => $this->input->post('bank_tf'),
				'rekening'        => $this->input->post('rek_tf'),
				'acc_owner'       => 'N',
				'add_time'        => date('Y-m-d H:i:s'),
				'add_user'        => $this->username,
				
			);
		
			$result_header = $this->db->insert('trs_bayar_bb', $data_header);
			
		}else{

			$data_header = array(
				'no_bayar'        => $this->input->post('no_bayar_bhn'),
				'tgl_bayar'       => $this->input->post('tgl_byr'),
				'attn'            => $this->input->post('id_hub'),
				'bayar_ke'        => $this->input->post('byr_ke'),
				'jenis_produk'    => $this->input->post('jns_prod'),
				'jenis_bayar'     => $this->input->post('jns_byr'),
				'jumlah_bayar'    => str_replace('.','',$this->input->post('jml_byr')),
				'bank'            => $this->input->post('bank_tf'),
				'rekening'        => $this->input->post('rek_tf'),
				'acc_owner'       => 'N',
				'add_time'        => date('Y-m-d H:i:s'),
				'add_user'        => $this->username,
			);
		
			$this->db->where('id_bayar_inv', $this->input->post('id_byr_inv'));
			$result_header = $this->db->update('trs_bayar_bb', $data_header);
			
		}
		return $result_header;
			
	}

	function simpanGDLaminasi()
	{
		$tgl_awal = $_POST["tgl_awal"];
		$tgl = $_POST["tgl"];
		$hari = date('d', strtotime($tgl));
		$bulan = date('m', strtotime($tgl));
		$tahun = date('Y', strtotime($tgl));
		$wA = 'AND ('.$hari.'_stok_awal IS NOT NULL OR '.$hari.'_stok_akhir IS NOT NULL OR '.$hari.'_in IS NOT NULL OR '.$hari.'_out IS NOT NULL)';
		$wH = $hari.'_stok_awal, '.$hari.'_stok_akhir, '.$hari.'_in, '.$hari.'_out';
		$cek = $this->db->query("SELECT*FROM m_gudang_lm WHERE bulan='$bulan' AND tahun='$tahun' $wA GROUP BY $wH");
		if($tgl == ''){
			$data = false; $msg = 'HARAP PILIH TANGGAL!';
		}else if($tgl < $tgl_awal){
			$data = false; $msg = 'PILIH TANGGAL KURANG DARI TANGGL STOK AWAL!';
		}else if($cek->num_rows() != 0){
			$data = false; $msg = 'DATA SUDAH ADA!';
		}else{
			$produk = $this->db->query("SELECT*FROM m_produk_lm WHERE jenis_lm='PPI' AND jenis_qty_lm!='kg' ORDER BY nm_produk_lm, ukuran_lm");
			foreach($produk->result() as $r){
				$stok_awal = ($_POST["hstok_awal_".$r->id_produk_lm] == '' || $_POST["hstok_awal_".$r->id_produk_lm] == 0) ? 0 : $_POST["hstok_awal_".$r->id_produk_lm];
				$stok_akhir = ($_POST["hstok_akhir_".$r->id_produk_lm] == '' || $_POST["hstok_akhir_".$r->id_produk_lm] == 0) ? 0 : $_POST["hstok_akhir_".$r->id_produk_lm];
				$in = str_replace('.', '', $_POST["in_".$r->id_produk_lm]);
				$out = str_replace('.', '', $_POST["out_".$r->id_produk_lm]);
				if(($stok_awal != 0 || $stok_awal != '') || ($in != 0 || $in != '') || ($out != 0 || $out != '')){
					$ket = trim($_POST["ket_".$r->id_produk_lm]);
					$cek2 = $this->db->query("SELECT*FROM m_gudang_lm WHERE bulan='$bulan' AND tahun='$tahun' AND id_produk_lm='$r->id_produk_lm'");
					if($cek2->num_rows() == 0){
						$gudang = [
							'id_produk_lm' => $r->id_produk_lm,
							'bulan' => $bulan,
							'tahun' => $tahun,
							$hari.'_stok_awal' => $stok_awal,
							$hari.'_in' => ($in == '') ? 0 : $in,
							$hari.'_out' => ($out == '') ? 0 : $out,
							$hari.'_stok_akhir' => $stok_akhir,
							$hari.'_ket' => ($ket == '') ? null : $ket,
						];
						$data = $this->db->insert('m_gudang_lm', $gudang);
					}else{
						$this->db->set($hari.'_stok_awal', $stok_awal);
						$this->db->set($hari.'_in', ($in == '') ? 0 : $in);
						$this->db->set($hari.'_out', ($out == '') ? 0 : $out);
						$this->db->set($hari.'_stok_akhir', $stok_akhir);
						$this->db->set($hari.'_ket', ($ket == '') ? null : $ket);
						$this->db->where('id_produk_lm', $r->id_produk_lm);
						$this->db->where('bulan', $bulan);
						$this->db->where('tahun', $tahun);
						$data = $this->db->update('m_gudang_lm');
					}
				}else{
					$data = true;
				}
				$msg = true;
			}
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function simpanGCcorrugated()
	{
		$id_pelanggan = $_POST["id_pelanggan"];
		$tgl_awal = $_POST["h_tgl_awal"];
		$hari = date('d', strtotime($tgl_awal));
		$bulan = date('m', strtotime($tgl_awal));
		$tahun = date('Y', strtotime($tgl_awal));
		if($tgl_awal == ''){
			$data = false; $msg = 'HARAP PILIH TANGGAL AWAL!';
		}else{
			$produk = $this->db->query("SELECT*FROM m_produk WHERE no_customer='$id_pelanggan' ORDER BY nm_produk");
			foreach($produk->result() as $r){
				$stok_awal = str_replace('.', '', $_POST["stok_awal_".$r->id_produk]);
				$stok_akhir = ($_POST["hstok_akhir_".$r->id_produk] == '' || $_POST["hstok_akhir_".$r->id_produk] == 0) ? 0 : str_replace('.', '', $_POST["hstok_akhir_".$r->id_produk]);
				$in = str_replace('.', '', $_POST["in_".$r->id_produk]);
				$inRtr = str_replace('.', '', $_POST["inrtr_".$r->id_produk]);
				$out = str_replace('.', '', $_POST["out_".$r->id_produk]);
				$outRtr = str_replace('.', '', $_POST["outrtr_".$r->id_produk]);
				$ket = trim($_POST["ket_".$r->id_produk]);
				$cek2 = $this->db->query("SELECT*FROM m_gudang_v2 WHERE bulan='$bulan' AND tahun='$tahun' AND id_pelanggan='$id_pelanggan' AND id_produk='$r->id_produk' ORDER BY id DESC LIMIT 1");
				if($cek2->num_rows() == 0 && ($stok_awal != 0 || $in != 0 || $inRtr != 0 || $out != 0 || $outRtr != 0 || $stok_akhir != 0)){
					$gudang = [
						'id_pelanggan' => $id_pelanggan,
						'id_produk' => $r->id_produk,
						'bulan' => $bulan,
						'tahun' => $tahun,
						$hari.'_stok_awal' => ($stok_awal == '' || $stok_awal == 0) ? 0 : $stok_awal,
						$hari.'_in' => ($in == '' || $in == 0) ? 0 : $in,
						$hari.'_in_rtr' => ($inRtr == '' || $inRtr == 0) ? 0 : $inRtr,
						$hari.'_out' => ($out == '' || $out == 0) ? 0 : $out,
						$hari.'_out_rtr' => ($outRtr == '' || $outRtr == 0) ? 0 : $outRtr,
						$hari.'_stok_akhir' => ($stok_akhir == '' || $stok_akhir == 0) ? 0 : $stok_akhir,
						$hari.'_ket' => ($ket == '') ? null : $ket,
						'updated_at' => date("Y-m-d H:i:s"),
					];
					$data = $this->db->insert('m_gudang_v2', $gudang);
				}else if($cek2->num_rows() != 0){
					// KALAU QTY SEMUA 0 NULL KAN!
					if($stok_awal == 0 && $in == 0 && $inRtr == 0 && $out == 0 && $outRtr == 0 && $stok_akhir == 0){
						$this->db->set($hari.'_stok_awal', null);
						$this->db->set($hari.'_in', null);
						$this->db->set($hari.'_in_rtr', null);
						$this->db->set($hari.'_out', null);
						$this->db->set($hari.'_out_rtr', null);
						$this->db->set($hari.'_stok_akhir', null);
					}
					// KALAU QTY SALAH SATU ADA ISI YA DI ISI
					if($stok_awal != 0 || $in != 0 || $inRtr != 0 || $out != 0 || $outRtr != 0 || $stok_akhir != 0){
						$this->db->set($hari.'_stok_awal', ($stok_awal == '' || $stok_awal == 0) ? 0 : $stok_awal);
						$this->db->set($hari.'_in', ($in == '' || $in == 0) ? 0 : $in);
						$this->db->set($hari.'_in_rtr', ($inRtr == '' || $inRtr == 0) ? 0 : $inRtr);
						$this->db->set($hari.'_out', ($out == '' || $out == 0) ? 0 : $out);
						$this->db->set($hari.'_out_rtr', ($outRtr == '' || $outRtr == 0) ? 0 : $outRtr);
						$this->db->set($hari.'_stok_akhir', ($stok_akhir == '' || $stok_akhir == 0) ? 0 : $stok_akhir);
					}
					$this->db->set($hari.'_ket', ($ket == '') ? null : $ket);
					// UPDATE JIKA ADA YANG DI UPDATE
					$stok_awalU = $cek2->row($hari.'_stok_awal');
					$inU = $cek2->row($hari.'_in');
					$in_rtrU = $cek2->row($hari.'_in_rtr');
					$outU = $cek2->row($hari.'_out');
					$out_rtrU = $cek2->row($hari.'_out_rtr');
					$stok_akhirU = $cek2->row($hari.'_stok_akhir');
					if($stok_awal != $stok_awalU || $in != $inU || $inRtr != $in_rtrU || $out != $outU || $outRtr != $out_rtrU || $stok_akhir != $stok_akhirU){
						$this->db->set('updated_at', date("Y-m-d H:i:s"));
					}
					$this->db->where('id', $cek2->row()->id);
					$data = $this->db->update('m_gudang_v2');
				}else{
					$data = true;
				}
			}
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function simpanGDListCorr()
	{
		$tgl_awal2 = $_POST["h_tgl_awal2"];
		$hari = date('d', strtotime($tgl_awal2));
		$bulan = date('m', strtotime($tgl_awal2));
		$tahun = date('Y', strtotime($tgl_awal2));
		$w1 = 'AND ('.$hari.'_stok_awal IS NOT NULL AND '.$hari.'_stok_akhir IS NOT NULL AND '.$hari.'_in IS NOT NULL AND '.$hari.'_out IS NOT NULL)';

		$pilih_tgl2 = $_POST["pilih_tgl2"];
		$hari2 = date('d', strtotime($pilih_tgl2));
		$bulan2 = date('m', strtotime($pilih_tgl2));
		$tahun2 = date('Y', strtotime($pilih_tgl2));
		$w2 = 'AND ('.$hari2.'_stok_awal IS NOT NULL AND '.$hari2.'_stok_akhir IS NOT NULL AND '.$hari2.'_in IS NOT NULL AND '.$hari2.'_out IS NOT NULL)';

		$gudang2 = $this->db->query("SELECT*FROM m_gudang_v2 g
		WHERE g.bulan='$bulan2' AND g.tahun='$tahun2' $w2
		GROUP BY g.bulan,g.tahun");
		
		if($pilih_tgl2 == ''){
			$data = false; $msg = 'PILIH TANGGAL!';
		}else if($pilih_tgl2 < $tgl_awal2){
			$data = false; $msg = 'PILIH TGL LEBIH KECIL DARI TGL STOK AWAL!!!';
		}else if($gudang2->num_rows() != 0){
			$data = false; $msg = 'DATA STOK GUDANG SUDAH ADA!';
		}else{
			$gudang = $this->db->query("SELECT i.nm_produk,MAX(g.id) AS id_last,g.* FROM m_gudang_v2 g
			INNER JOIN m_produk i ON g.id_produk=i.id_produk
			WHERE g.bulan='$bulan' AND g.tahun='$tahun' $w1
			GROUP BY g.id_produk ORDER BY i.nm_produk ASC");
			foreach($gudang->result() as $r){
				$stok_awal = str_replace('.', '', $_POST["stok_awal2_".$r->id_produk]);
				$stok_akhir = str_replace('.', '', $_POST["hstok_akhir2_".$r->id_produk]);
				$in = str_replace('.', '', $_POST["in2_".$r->id_produk]);
				$inrtr = str_replace('.', '', $_POST["inrtr2_".$r->id_produk]);
				$out = str_replace('.', '', $_POST["out2_".$r->id_produk]);
				$outrtr = str_replace('.', '', $_POST["outrtr2_".$r->id_produk]);
				$ket = trim($_POST["ket2_".$r->id_produk]);
				// KALAU QTY SEMUA 0 NULL KAN!
				if($stok_awal == 0 && $in == 0 && $inrtr == 0 && $out == 0 && $outrtr == 0 && $stok_akhir == 0){
					$this->db->set($hari2.'_stok_awal', null);
					$this->db->set($hari2.'_in', null);
					$this->db->set($hari2.'_in_rtr', null);
					$this->db->set($hari2.'_out', null);
					$this->db->set($hari2.'_out_rtr', null);
					$this->db->set($hari2.'_stok_akhir', null);
				}
				// KALAU QTY SALAH SATU ADA ISI YA DI ISI
				if($stok_awal != 0 || $in != 0 || $inrtr != 0 || $out != 0 || $outrtr != 0 || $stok_akhir != 0){
					$this->db->set($hari2.'_stok_awal', ($stok_awal == '' || $stok_awal == 0) ? 0 : $stok_awal);
					$this->db->set($hari2.'_in', ($in == '' || $in == 0) ? 0 : $in);
					$this->db->set($hari2.'_in_rtr', ($inrtr == '' || $inrtr == 0) ? 0 : $inrtr);
					$this->db->set($hari2.'_out', ($out == '' || $out == 0) ? 0 : $out);
					$this->db->set($hari2.'_out_rtr', ($outrtr == '' || $outrtr == 0) ? 0 : $outrtr);
					$this->db->set($hari2.'_stok_akhir', ($stok_akhir == '' || $stok_akhir == 0) ? 0 : $stok_akhir);
				}
				$this->db->set($hari2.'_ket', ($ket == '') ? null : $ket);
				$this->db->set('updated_at', date("Y-m-d H:i:s"));
				// UPDATE JIKA ADA DATA / INSERT JIKA BELUM ADA DATA
				if($gudang2->num_rows() == 0 && $bulan != $bulan2){
					$this->db->set('id_pelanggan', $r->id_pelanggan);
					$this->db->set('id_produk', $r->id_produk);
					$this->db->set('bulan', $bulan2);
					$this->db->set('tahun', $tahun2);
					$data = $this->db->insert('m_gudang_v2');
				}else{
					$this->db->where('id', $r->id_last);
					$data = $this->db->update('m_gudang_v2');
				}
			}
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function simpanGDItemGlobal()
	{
		$g_kode_produk = preg_replace('/\s/', '', $_POST["g_kode_produk"]);
		$g_nm_produk = $_POST["g_nm_produk"];

		// CEK
		$cek1 = $this->db->query("SELECT*FROM m_produk_mnl WHERE kd_produk_mnl='$g_kode_produk'");

		if($g_kode_produk == '' || $g_nm_produk == ''){
			$data = false; $msg = 'INPUTAN TIDAK BOLEH KOSONG!';
		}else if($cek1->num_rows() > 0){
			$data = false; $msg = 'KODE ITEM SUDAH ADA!';
		}else{
			$l = [
				'kd_produk_mnl' => $g_kode_produk,
				'nm_produk_mnl' => $g_nm_produk,
				'creat_at' => date("Y-m-d H:i:s"),
				'creat_by' => $this->session->userdata('username'),
			];
			$data = $this->db->insert("m_produk_mnl", $l);
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function btnGBproduk()
	{
		$id_produk = $_POST["id_produk"];
		$id_mnl = $_POST["id_mnl"];
		$opsi = $_POST["opsi"];

		if($opsi == 'ADD'){
			$this->db->set("id_mnl", $id_mnl);
		}else{
			$this->db->set("id_mnl", null);
		}
		$this->db->where("id_produk", $id_produk);
		$data = $this->db->update("m_produk");
		$msg = 'BERHASIL!';

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function clickGudang()
	{
		$id_pelanggan = $_POST["id_pelanggan"];
		$id_produk = $_POST["id_produk"];
		$tgl = $_POST["tgl_input"];
		$stok_awal = $_POST["stok_awal"];
		$in2 = $_POST["in2"];
		$inrtr = $_POST["inrtr"];
		$out = $_POST["out"];
		$outrtr = $_POST["outrtr"];
		$stok_akhir = $_POST["stok_akhir"];
		$ket = $_POST["ket"];
		$opsi = $_POST["opsi"];
		$tgl_lama = $_POST["tgl_lama"];
		$id_gudang = $_POST["id_gudang"];

		if(($stok_awal == 0 && $in2 == 0 && $inrtr == 0 && $out == 0 && $outrtr == 0 && $stok_akhir == 0) || ($stok_awal == '' && $in2 == '' && $inrtr == '' && $out == '' && $outrtr == '' && $stok_akhir == '')){
			$data = false;
			$msg = 'CEK LAGI INPUTAN!';
		}else if($stok_akhir < 0 || $stok_akhir == ''){
			$data = false;
			$msg = 'CEK LAGI STOK AKHIR!';
		}else if($tgl == ''){
			$data = false;
			$msg = 'PILIH TANGGAL!';
		}else if($tgl < $tgl_lama){
			$data = false;
			$msg = 'PILIH TANGGAL LEBIH KECIL!';
		}else{
			$l = [
				'stok_awal' => $stok_awal,
				'in' => $in2,
				'in_rtr' => $inrtr,
				'out' => $out,
				'out_rtr' => $outrtr,
				'stok_akhir' => $stok_akhir,
			];
			$msg = '';
			if($opsi == 'ADD'){
				$this->db->set("ket", ($ket == '') ? null : $ket);
				$this->db->set("id_pelanggan", $id_pelanggan);
				$this->db->set("id_produk", $id_produk);
				$this->db->set("tgl", $tgl);
				$this->db->set("created_at", date("Y-m-d H:i:s"));
				$this->db->set("created_by", $this->session->userdata('username'));
				$data = $this->db->insert("m_gudang_v3", $l);
				$msg = 'BERHASIL INPUT DATA!';
			}
			if($opsi == 'EDIT'){
				$this->db->set("ket", ($ket == '') ? null : $ket);
				$this->db->set("updated_at", date("Y-m-d H:i:s"));
				$this->db->set("updated_by", $this->session->userdata('username'));
				$this->db->where("id", $id_gudang);
				$data = $this->db->update("m_gudang_v3", $l);
				$msg = 'BERHASIL EDIT DATA!';
			}
			// INPUT DI PERCUSTOMER JIKA DATA GLOBAL
			// if($data && $id_pelanggan == 0){
			// 	// DATA PRODUK YANG KE LINK
			// 	$produkMNL = $this->db->query("SELECT*FROM m_produk r WHERE r.id_mnl='$id_produk'");
			// 	if($produkMNL->num_rows() != 0){
			// 		foreach($produkMNL->result() as $m){
			// 			$l2 = [
			// 				'tgl' => $tgl,
			// 				'id_pelanggan' => $m->no_customer,
			// 				'id_produk' => $m->id_produk,
			// 				'stok_awal' => $stok_awal,
			// 				'in' => $in2,
			// 				'in_rtr' => $inrtr,
			// 				'out' => $out,
			// 				'out_rtr' => $outrtr,
			// 				'stok_akhir' => $stok_akhir,
			// 				'ket' => 'GLOBAL',
			// 			];
			// 			// CEK INPUTAN GUDANG TERAKHIR
			// 			$lastGD = $this->db->query("SELECT*FROM m_gudang_v3 WHERE id_pelanggan='$m->no_customer' AND id_produk='$m->id_produk' ORDER BY id DESC LIMIT 1");
			// 			if($lastGD->num_rows() == 0){
			// 				$this->db->set("created_at", date("Y-m-d H:i:s"));
			// 				$this->db->set("created_by", $this->session->userdata('username'));
			// 				$this->db->insert("m_gudang_v3", $l2);
			// 			}else{
			// 				// CEK TGL YANG SAMA
			// 				$lastGDtgl = $this->db->query("SELECT*FROM m_gudang_v3 WHERE id_pelanggan='$m->no_customer' AND id_produk='$m->id_produk' AND tgl='$tgl' ORDER BY id DESC LIMIT 1");
			// 				if($lastGDtgl->num_rows() == 0){
			// 					$this->db->set("created_at", date("Y-m-d H:i:s"));
			// 					$this->db->set("created_by", $this->session->userdata('username'));
			// 					$this->db->insert("m_gudang_v3", $l2);
			// 				}else{
			// 					if($opsi == 'ADD'){
			// 						$this->db->set("created_at", date("Y-m-d H:i:s"));
			// 						$this->db->set("created_by", $this->session->userdata('username'));
			// 						$this->db->insert("m_gudang_v3", $l2);
			// 					}
			// 					if($opsi == 'EDIT'){
			// 						$this->db->set("updated_at", date("Y-m-d H:i:s"));
			// 						$this->db->set("updated_by", $this->session->userdata('username'));
			// 						$this->db->where("id", $lastGDtgl->row()->id);
			// 						$this->db->update("m_gudang_v3", $l2);
			// 					}
			// 				}
			// 			}
			// 		}
			// 	}
			// }
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function loadGudang()
	{
		$opsi = $_POST["opsi"];
		if($opsi == 'cor'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo IS NULL AND g.gd_id_plan_finishing IS NULL";
		}else if($opsi == 'flexo'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo!='0' AND g.gd_id_plan_finishing IS NULL";
		}else if($opsi == 'finishing'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo!='0' AND g.gd_id_plan_finishing!='0'";
		}else{
			$where = "";
		}
		$data = $this->db->query("SELECT COUNT(g.id_gudang) AS jml,p.nm_pelanggan,p.attn,i.nm_produk,g.* FROM m_gudang g
		INNER JOIN m_produk i ON g.gd_id_produk=i.id_produk
		INNER JOIN m_pelanggan p ON g.gd_id_pelanggan=p.id_pelanggan
		INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
		INNER JOIN trs_po t ON w.kode_po=t.kode_po AND w.id_pelanggan=t.id_pelanggan
		WHERE g.gd_cek_spv='Open' AND t.status_kiriman='Open' $where
		GROUP BY p.nm_pelanggan,g.gd_id_produk");
		return [
			'data' => $data->result(),
			'opsi' => $opsi,
			'id_pelanggan' => $_POST["id_pelanggan"],
			'id_produk' => $_POST["id_produk"],
		];
	}

	function loadListProduksiPlan()
	{
		$opsi = $_POST["opsi"];
		$id_pelanggan = $_POST["id_pelanggan"];
		$id_produk = $_POST["id_produk"];
		if($opsi == 'cor'){
			$data = $this->db->query("SELECT w.kode_po,COUNT(g.id_gudang) AS jml_gd,g.* FROM m_gudang g
			INNER JOIN plan_cor c ON g.gd_id_plan_cor=c.id_plan
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po AND w.id_pelanggan=t.id_pelanggan
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NULL AND g.gd_id_plan_finishing IS NULL AND g.gd_cek_spv='Open' 
			GROUP BY g.gd_id_pelanggan,g.gd_id_produk,w.kode_po");
		}else if($opsi == 'flexo'){
			$data = $this->db->query("SELECT w.kode_po,COUNT(g.id_gudang) AS jml_gd,g.* FROM m_gudang g
			INNER JOIN plan_flexo fx ON g.gd_id_plan_cor=fx.id_plan_cor AND g.gd_id_plan_flexo=fx.id_flexo
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po AND w.id_pelanggan=t.id_pelanggan
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NOT NULL AND g.gd_id_plan_finishing IS NULL AND g.gd_cek_spv='Open' 
			GROUP BY g.gd_id_pelanggan,g.gd_id_produk,w.kode_po");
		}else{
			$data = $this->db->query("SELECT w.kode_po,COUNT(g.id_gudang) AS jml_gd,g.* FROM m_gudang g
			INNER JOIN plan_finishing fs ON g.gd_id_plan_cor=fs.id_plan_cor AND g.gd_id_plan_flexo=fs.id_plan_flexo AND g.gd_id_plan_finishing=fs.id_fs
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po AND w.id_pelanggan=t.id_pelanggan
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NOT NULL AND g.gd_id_plan_finishing IS NOT NULL AND g.gd_cek_spv='Open' 
			GROUP BY g.gd_id_pelanggan,g.gd_id_produk,w.kode_po");
		}
		return $data;
	}

	function clickHasilProduksiPlan()
	{
		$opsi = $_POST["opsi"];
		$id_pelanggan = $_POST["id_pelanggan"];
		$id_produk = $_POST["id_produk"];
		$no_po = $_POST["no_po"];

		if($opsi == 'cor'){
			$data = $this->db->query("SELECT g.*,c.* FROM m_gudang g
			INNER JOIN plan_cor c ON g.gd_id_plan_cor=c.id_plan
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND w.kode_po='$no_po' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NULL AND g.gd_id_plan_finishing IS NULL
			ORDER BY c.tgl_plan");
		}else if($opsi == 'flexo'){
			$data = $this->db->query("SELECT g.*,fx.* FROM m_gudang g
			INNER JOIN plan_flexo fx ON g.gd_id_plan_cor=fx.id_plan_cor AND g.gd_id_plan_flexo=fx.id_flexo
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND w.kode_po='$no_po' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NOT NULL AND g.gd_id_plan_finishing IS NULL
			ORDER BY fx.tgl_flexo");
		}else{
			$data = $this->db->query("SELECT g.*,fs.* FROM m_gudang g
			INNER JOIN plan_finishing fs ON g.gd_id_plan_cor=fs.id_plan_cor AND g.gd_id_plan_flexo=fs.id_plan_flexo AND g.gd_id_plan_finishing=fs.id_fs
			INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
			INNER JOIN trs_po t ON w.kode_po=t.kode_po
			WHERE g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND w.kode_po='$no_po' AND t.status_kiriman='Open'
			AND g.gd_id_plan_cor IS NOT NULL AND g.gd_id_plan_flexo IS NOT NULL AND g.gd_id_plan_finishing IS NOT NULL
			ORDER BY fs.tgl_fs");
		}

		return $data;
	}

	function simpanGudang()
	{
		$id_gudang = $_POST["id_gudang"];
		$good = $_POST["good"];
		$reject = $_POST["reject"];
		$opsi = $_POST["opsi"];
		$id_pelanggan = $_POST["id_pelanggan"];
		$id_produk = $_POST["id_produk"];
		$no_po = $_POST["no_po"];
		$i = $_POST["i"];

		// UPDATE GUDANG
		if($good < 0 || $good == 0 || $good == ""){
			$data = false;
			$msg = "HASIL TIDAK BOLEH KOSONG!";
		}else if($reject < 0 || $reject == ""){
			$data = false;
			$msg = "REJECT HARUS DIISI!";
		}else{
			$this->db->set("gd_good_qty", $good);
			$this->db->set("gd_reject_qty", $reject);
			$this->db->set("gd_cek_spv", 'Close');
			$this->db->where("id_gudang", $id_gudang);
			$data = $this->db->update("m_gudang");
			$msg = "OK!";
		}

		if($opsi == 'cor'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo IS NULL AND g.gd_id_plan_finishing IS NULL";
		}else if($opsi == 'flexo'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo!='0' AND g.gd_id_plan_finishing IS NULL";
		}else if($opsi == 'finishing'){
			$where = "AND g.gd_id_plan_cor!='0' AND g.gd_id_plan_flexo!='0' AND g.gd_id_plan_finishing!='0'";
		}else{
			$where = "";
		}
		// UPDATE HEADER SPAN
		$h_span = $this->db->query("SELECT COUNT(g.id_gudang) AS h_jml FROM m_gudang g
		INNER JOIN m_pelanggan p ON g.gd_id_pelanggan=p.id_pelanggan
		INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
		INNER JOIN trs_po t ON w.kode_po=t.kode_po
		WHERE g.gd_cek_spv='Open' AND g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND t.status_kiriman='Open' $where
		GROUP BY p.nm_pelanggan,g.gd_id_produk")->row();
		// UPDATE ISI SPAN
		$i_span = $this->db->query("SELECT COUNT(g.id_gudang) AS i_jml FROM m_gudang g
		INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
		INNER JOIN trs_po t ON w.kode_po=t.kode_po
		WHERE g.gd_cek_spv='Open' AND g.gd_id_pelanggan='$id_pelanggan' AND g.gd_id_produk='$id_produk' AND w.kode_po='$no_po' AND t.status_kiriman='Open' $where 
		GROUP BY g.gd_id_pelanggan,g.gd_id_produk,w.kode_po")->row();

		return [
			'data' => $data,
			'msg' => $msg,
			'h_span' => $h_span,
			'i_span' => $i_span,
			'i' => $i,
		];
	}

	function closeGudang()
	{
		// GET DATA
		$kode_po = $_POST["kode_po"];
		$getPO = $this->db->query("SELECT*FROM m_gudang g
		INNER JOIN trs_wo w ON g.gd_id_trs_wo=w.id
		WHERE w.kode_po='$kode_po'");
		foreach($getPO->result() as $po){
			$this->db->set('gd_status', 'Close');
			$this->db->where('id_gudang', $po->id_gudang);
			$updateGudang = $this->db->update('m_gudang');
		}

		// GET DATA
		$id_gudang = $_POST["id_gudang"];
		$getData = $this->db->query("SELECT p.nm_pelanggan,i.nm_produk,g.* FROM m_gudang g
		INNER JOIN m_pelanggan p ON g.gd_id_pelanggan=p.id_pelanggan
		INNER JOIN m_produk i ON g.gd_id_produk=i.id_produk
		WHERE g.id_gudang='$id_gudang'")->row();

		return [
			'data' => $updateGudang,
			'gd_id_pelanggan' => $getData->gd_id_pelanggan,
			'gd_id_produk' => $getData->gd_id_produk,
			'nm_pelanggan' => $getData->nm_pelanggan,
			'nm_produk' => $getData->nm_produk,
		];
	}

	function openGudang()
	{
		// open
		$id_gudang = $_POST["id_gudang"];
		$this->db->set('gd_status', 'Open');
		$this->db->where('id_gudang', $id_gudang);
		$updateGudang = $this->db->update('m_gudang');

		// GET DATA
		$getData = $this->db->query("SELECT p.nm_pelanggan,i.nm_produk,g.* FROM m_gudang g
		INNER JOIN m_pelanggan p ON g.gd_id_pelanggan=p.id_pelanggan
		INNER JOIN m_produk i ON g.gd_id_produk=i.id_produk
		WHERE g.id_gudang='$id_gudang'")->row();

		return [
			'data' => $updateGudang,
			'gd_id_pelanggan' => $getData->gd_id_pelanggan,
			'gd_id_produk' => $getData->gd_id_produk,
			'nm_pelanggan' => $getData->nm_pelanggan,
			'nm_produk' => $getData->nm_produk,
		];
	}

	//

	function revisiSJBox()
	{
		$rk = $this->db->query("SELECT*FROM m_rencana_kirim WHERE rk_status='Open' AND rk_urut='0' AND id_pl_box IS NULL");
		foreach($rk->result() as $r){
			$this->db->set('rk_sj', $_POST["revisi"]);
			$this->db->where('id_rk', $r->id_rk);
			$data = $this->db->update('m_rencana_kirim');
		}

		return [
			'data' => $data,
		];
	}

	function batalRev()
	{
		$id = $_POST["id"];
		$pL = $this->db->query("SELECT*FROM pl_box WHERE id='$id'");
		$urut = $pL->row()->no_pl_urut;
		$tgl = $pL->row()->tgl;
		$grPL = $this->db->query("SELECT*FROM pl_box WHERE tgl='$tgl' AND no_pl_urut='$urut' GROUP BY no_surat");
		$cek = $this->db->query("SELECT*FROM m_rencana_kirim WHERE rk_tgl='$tgl' AND rk_urut='$urut' AND dev_tgl IS NOT NULL AND dev_urut IS NOT NULL");

		if($cek->num_rows() > 0){
			$delTimb = false; $delJasa = false; $delRk = false; $updRk = false; $delPL = false; $uSys = false; $data = false; $msg = 'SURAT JALAN SUDAH KE LINK DENGAN DELIVERY SYSTEM!';
		}else{
			// UPDATE TIMBANGAN SYS
			$this->db->set('timb_tgl', null);
			$this->db->set('timb_urut', null);
			$this->db->where('timb_tgl', $tgl);
			$this->db->where('timb_urut', $urut);
			$uSys = $this->db->update('trs_dev_sys');
			// HAPUS TIMBANGAN
			if($grPL->num_rows() == 1){
				$this->db->where('urut_t', $pL->row()->no_pl_urut);
				$this->db->where('tgl_t', $pL->row()->tgl);
				$delTimb = $this->db->delete('m_jembatan_timbang');
			}else{
				$delTimb = false;
			}
			// HAPUS JASA
			$this->db->where('urut', $pL->row()->no_pl_urut);
			$this->db->where('tgl', $pL->row()->tgl);
			$this->db->where('id_pl_box', $pL->row()->id);
			$this->db->where('jenis', 'CORR');
			$delJasa = $this->db->delete('m_jasa');
			// HAPUS RENCANA KIRIM
			if($pL->row()->stat_sj == 'new'){
				$this->db->where('id_pl_box', $id);
				$delRk = $this->db->delete('m_rencana_kirim');
				$updRk = false;
			}else{
				$delRk = false;
				$rK = $this->db->query("SELECT*FROM m_rencana_kirim WHERE id_pl_box='$id'");
				foreach($rK->result() as $r){
					$this->db->set('rk_tgl', date('Y-m-d'));
					$this->db->set('rk_status', 'Open');
					$this->db->set('id_pl_box', null);
					$this->db->where('id_rk', $r->id_rk);
					$updRk = $this->db->update('m_rencana_kirim');
				}
			}
			// HAPUS PACKING LIST
			$this->db->where('id', $_POST["id"]);
			$delPL = $this->db->delete('pl_box');
			$data = true; $msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'delTimb' => $delTimb,
			'delJasa' => $delJasa,
			'delRk' => $delRk,
			'updRk' => $updRk,
			'delPL' => $delPL,
			'uSys' => $uSys,
		];
	}

	function simpanCartRKSJ()
	{
		foreach($this->cart->contents() as $r){
			$data = array(
				'rk_tgl' => date('Y-m-d'),
				'id_pelanggan' => $r['options']['id_pelanggan'],
				'id_produk' => $r['options']['id_produk'],
				'kategori' => $r['options']['kategori'],
				'id_gudang' => $r['options']['id_gudang'],
				'qty_muat' => $r['options']['qty_muat'],
				'rk_tonase' => $r['options']['rk_tonase'],
				'rk_kode_po' => $r['options']['rk_kode_po'],
				'rk_bb' => $r['options']['rk_bb'],
				'c_kl' => 0,
			);
			$insertRencanaKirim = $this->db->insert('m_rencana_kirim', $data);
		}

		return [
			'insertRencanaKirim' => $insertRencanaKirim,
		];
	}

	function editListUrutRK()
	{
		$tgl = date('Y-m-d');
		$opsi = $_POST["opsi"];
		$urut = $_POST["urut"];

		if($urut < 0) {
			$data = false;
			$msg = 'NO URUT SALAH!';
		}else if($opsi == 'new'){
			$cekKirim = $this->db->query("SELECT*FROM pl_box WHERE tgl='$tgl' AND no_pl_urut='$urut'");
			if($cekKirim->num_rows() == 0){
				$this->db->set('rk_urut', $_POST["urut"]);
				$this->db->where('id_rk', $_POST["id_rk"]);
				$data = $this->db->update('m_rencana_kirim');
				$msg = 'BERHASIL!';
			}else{
				$data = false;
				$msg = 'NO URUT SUDAH TERPAKAI!';
			}
		}else{
			$this->db->set('rk_urut', $_POST["urut"]);
			$this->db->where('id_rk', $_POST["id_rk"]);
			$data = $this->db->update('m_rencana_kirim');
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function editListRencanaKirim()
	{
		if($_POST["muat"] == 0){
			$data = false;
			$msg = 'MUAT TIDAK BOLEH KOSONG!';
		}else{
			$this->db->set('qty_muat', $_POST["muat"]);
			$this->db->set('rk_tonase', $_POST["tonase"]);
			$this->db->where('id_rk', $_POST["id_rk"]);
			$data = $this->db->update('m_rencana_kirim');
			$msg = 'BERHASIL';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function hapusListRencanaKirim()
	{
		$this->db->where('id_rk', $_POST["id_rk"]);
		$data = $this->db->delete('m_rencana_kirim');

		return [
			'data' => $data,
		];
	}

	function selesaiMuat()
	{
		$urut = $_POST["urut"];
		$opsi = $_POST["opsi"];
		$rev_tgl = $_POST["rev_tgl"];
		$cekMuat = $this->db->query("SELECT p.ppn,r.* FROM m_rencana_kirim r
		INNER JOIN trs_po_detail p ON r.id_produk=p.id_produk AND r.id_pelanggan=p.id_pelanggan AND r.rk_kode_po=p.kode_po
		WHERE r.rk_urut='$urut' AND r.rk_status='Open'");
		$cek2 = $this->db->query("SELECT*FROM m_rencana_kirim WHERE rk_tgl='$rev_tgl' AND rk_urut='$urut' AND dev_tgl IS NOT NULL AND dev_urut IS NOT NULL");

		$tglNow = date('Y-m-d');
		// NEW DAN REVISI
		($opsi == 'new') ? $tgl = date('Y-m-d') : $tgl = $rev_tgl;

		if($cek2->num_rows() != 0 && $opsi == 'revisi'){
			$insertPl = false;
			$updateIDplBox = false;
			$msg = 'MUATAN SUDAH KE LINK DENGAN DELIVERY SYSTEM!!';
		}else if($tglNow == $tgl && $opsi == 'revisi'){
			$insertPl = false;
			$updateIDplBox = false;
			$msg = 'TANGGAL SAMA!';
		}else if($rev_tgl == '' && $opsi == 'revisi'){
			$insertPl = false;
			$updateIDplBox = false;
			$msg = 'TANGGAL KOSONG!';
		}else{
			// INSERT PL BOX
			foreach($cekMuat->result() as $r){
				($r->kategori == "BOX") ? $kategori = 'BOX' : $kategori = 'SHEET';
				$blnRomami = $this->m_fungsi->blnRomami($tgl);
				if($r->ppn == "PP"){
					$pajak = 'ppn'; $sjSo = 'A'; $pkb = '';
				}else{
					$pajak = 'non'; $sjSo = 'B'; $pkb = '.';
				}

				$id_hub = $this->db->query("SELECT h.aka,p.* FROM trs_po p INNER JOIN m_hub h ON p.id_hub=h.id_hub WHERE p.kode_po='$r->rk_kode_po'")->row();
				if($id_hub->id_hub != 7 && $tglNow < '2026-08-31'){
					$no_surat = '000/'.$id_hub->aka.'/'.$blnRomami.'/'.substr(date('Y'),2,2);
					$no_so = '000/'.$id_hub->aka.'/'.$blnRomami.'/'.substr(date('Y'),2,2);
					$no_pkb = '000/'.$id_hub->aka.'/'.$blnRomami.'/'.substr(date('Y'),2,2);
				}else{
					$no_surat = '000/'.$kategori.'/'.$blnRomami.'/'.substr(date('Y'),2,2).'/'.$sjSo;
					$no_so = '000/SO-'.$kategori.'/'.$blnRomami.'/'.substr(date('Y'),2,2).'/'.$sjSo;
					$no_pkb = '000/'.substr(date('Y'),2,2).'/'.$kategori.$pkb;
				}

				$data = [
					'id_perusahaan' => $r->id_pelanggan,
					'id_hub' => $id_hub->id_hub,
					'tgl' => $tgl,
					'no_surat' => $no_surat,
					'no_so' => $no_so,
					'no_pkb' => $no_pkb,
					'no_kendaraan' => '',
					'no_po' => $r->rk_kode_po,
					'pajak' => $pajak,
					'no_pl_urut' => $urut,
					'kategori' => $kategori,
					'stat_sj' => $opsi,
					'updated_at' => date("Y-m-d H:i:s"),
					'created_at' => $this->session->userdata('username'),
				];

				// CEK JIKA CUSTOMER DENGAN PO DAN KATEGORI YANG SAMA ABAIKAN
				$cekPL = $this->db->query("SELECT*FROM pl_box WHERE tgl='$tgl' AND stat_sj='$opsi' AND id_perusahaan='$r->id_pelanggan' AND no_po='$r->rk_kode_po' AND no_pl_urut='$urut' AND kategori='$kategori'");
				if($cekPL->num_rows() == 0){
					$insertPl = $this->db->insert('pl_box', $data);
				}else{
					$insertPl = true;
				}

				// UPDATE TANGGAL RENCANA KIRIM REVISI
				if($opsi == 'revisi'){
					$this->db->set('rk_tgl', $tgl);
					$this->db->where('id_rk', $r->id_rk);
					$this->db->update('m_rencana_kirim');
				}
			}

			// MASUKKAN LIST RENCANA KIRIM KE PACKING LIST, CUSTOMER DAN PO YANG SAMA
			$getPL = $this->db->query("SELECT*FROM pl_box WHERE tgl='$tgl' AND stat_sj='$opsi' AND no_pl_urut='$urut'");
			foreach($getPL->result() as $l){
				$this->db->set('id_pl_box', $l->id);
				$this->db->set('rk_status', 'Close');
				$this->db->where('rk_tgl', $l->tgl);
				$this->db->where('rk_urut', $l->no_pl_urut);
				$this->db->where('rk_kode_po', $l->no_po);
				$this->db->where('kategori', $l->kategori);
				$this->db->where('rk_sj', $opsi);
				$updateIDplBox = $this->db->update('m_rencana_kirim');
			}

			// MASUKKAN NOPOL DI PL REVISI
			if($updateIDplBox && $opsi == 'revisi'){
				$getNo = $this->db->query("SELECT*FROM pl_box WHERE tgl='$tgl' AND no_pl_urut='$urut' AND stat_sj='new' AND no_kendaraan!='' GROUP BY no_kendaraan");
				if($getNo->num_rows() != 0){
					foreach($getPL->result() as $o){
						$this->db->set('no_kendaraan', $getNo->row()->no_kendaraan);
						$this->db->set('driver', $getNo->row()->driver);
						$this->db->set('expedisi', $getNo->row()->expedisi);
						$this->db->where('tgl', $o->tgl);
						$this->db->where('no_pl_urut', $o->no_pl_urut);
						$this->db->where('stat_sj', 'revisi');
						$this->db->update('pl_box');
					}
				}
			}

			$msg = 'OK!';
		}

		return [
			'insertPl' => $insertPl,
			'updateIDplBox' => $updateIDplBox,
			'msg' => $msg,
		];
	}

	function btnBatalPengiriman()
	{
		$tgl = $_POST["tgl"];
		$urut = $_POST["urut"];

		$cek1 = $this->db->query("SELECT*FROM m_rencana_kirim r
		INNER JOIN pl_box p ON r.id_pl_box=p.id AND r.rk_urut=p.no_pl_urut
		INNER JOIN invoice_detail d ON p.no_surat=d.no_surat
		WHERE r.rk_tgl='$tgl' AND r.rk_urut='$urut'");
		$cek2 = $this->db->query("SELECT*FROM m_rencana_kirim WHERE rk_tgl='$tgl' AND rk_urut='$urut' AND dev_tgl IS NOT NULL AND dev_urut IS NOT NULL");

		if($cek1->num_rows() > 0){
			$deletePL = false; $updateRK = false; $deleteTimb = false; $deleteJasa = false; $data = false; $msg = 'SURAT JALAN SUDAH JADI INVOICE!';
		}else if($cek2->num_rows() > 0){
			$deletePL = false; $updateRK = false; $deleteTimb = false; $deleteJasa = false; $data = false; $msg = 'SURAT JALAN SUDAH KE LINK DENGAN DELIVERY SYSTEM!';
		}else{
			// HAPUS PACKING LIST
			$this->db->where('tgl', $tgl);
			$this->db->where('no_pl_urut', $urut);
			$deletePL = $this->db->delete('pl_box');
			// UPDATE RENCANA KIRIM
			$this->db->set('id_pl_box', null);
			$this->db->set('rk_status', 'Open');
			$this->db->where('rk_tgl', $tgl);
			$this->db->where('rk_urut', $urut);
			$updateRK = $this->db->update('m_rencana_kirim');
			// HAPUS TIMBANGAN
			$this->db->where('urut_t', $urut);
			$this->db->where('tgl_t', $tgl);
			$deleteTimb = $this->db->delete('m_jembatan_timbang');
			// HAPUS JASA
			$this->db->where('tgl', $tgl);
			$this->db->where('urut', $urut);
			$this->db->where('jenis', 'CORR');
			$deleteJasa = $this->db->delete('m_jasa');
			$data = true; $msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'deletePL' => $deletePL,
			'updateRK' => $updateRK,
			'deleteTimb' => $deleteTimb,
			'deleteJasa' => $deleteJasa,
		];
	}

	function addPengirimanNoPlat()
	{
		$tgl = $_POST["tgl"];
		$urut = $_POST["urut"];
		$plat = $_POST["plat"];

		// TIMBANGAN
		$qTimb = $this->db->query("SELECT*FROM m_jembatan_timbang WHERE urut_t='$urut' AND tgl_t='$tgl' GROUP BY urut_t, tgl_t");
		if($qTimb->num_rows() > 0){
			$this->db->set("no_polisi", $plat);
			$this->db->where("urut_t", $urut);
			$this->db->where("tgl_t", $tgl);
			$timb = $this->db->update("m_jembatan_timbang");
		}else{
			$timb = false;
		}

		$this->db->set('no_kendaraan', $plat);
		$this->db->where('tgl', $tgl);
		$this->db->where('no_pl_urut', $urut);
		$addPlat = $this->db->update('pl_box');

		return [
			'addPlat' => $addPlat,
			'timb' => $timb,
		];
	}

	function addSupirEkspedisi()
	{
		$tgl = $_POST["tgl"];
		$urut = $_POST["urut"];
		$supir = $_POST["supir"];
		$ekspedisi = $_POST["ekspedisi"];
		$opsi = $_POST["opsi"];

		// TIMBANGAN
		$qTimb = $this->db->query("SELECT*FROM m_jembatan_timbang WHERE urut_t='$urut' AND tgl_t='$tgl' GROUP BY urut_t, tgl_t");
		if($qTimb->num_rows() > 0){
			$this->db->set("nm_sopir", $supir);
			$this->db->where("urut_t", $urut);
			$this->db->where("tgl_t", $tgl);
			$timb = $this->db->update("m_jembatan_timbang");
		}else{
			$timb = false;
		}

		if($opsi == 'supir'){
			$this->db->set('driver', $supir);
		}else{
			$this->db->set('expedisi', $ekspedisi);
		}
		$this->db->where('tgl', $tgl);
		$this->db->where('no_pl_urut', $urut);
		$data = $this->db->update('pl_box');

		return [
			'data' => $data,
			'timb' => $timb,
		];
	}

	function editPengirimanNoSJ()
	{
		$id_pl = $_POST["id_pl"];
		$no_surat = $_POST["no_surat"];

		$cekPrint = $this->db->query("SELECT*FROM pl_box WHERE id='$id_pl' AND cetak_sj='acc'");
		if($cekPrint->num_rows() == 0){
			$pl = $this->db->query("SELECT*FROM pl_box WHERE id='$id_pl'")->row();
			$sj = explode('/', $pl->no_surat);
			$so = explode('/', $pl->no_so);
			$pkb = explode('/', $pl->no_pkb);
	
			if($pl->id_hub != 7 && date('Y-m-d') < '2026-08-31'){
				$noSJ = $no_surat.'/'.$sj[1].'/'.$sj[2].'/'.$sj[3];
				$noSO = $no_surat.'/'.$so[1].'/'.$so[2].'/'.$so[3];
				$noPKB = $no_surat.'/'.$pkb[1].'/'.$pkb[2].'/'.$pkb[3];
				$thn = $sj[3];
				$cekSJ = $this->db->query("SELECT*FROM pl_box WHERE no_surat LIKE '$no_surat/%' AND no_surat LIKE '%/$thn' AND id_hub='$pl->id_hub'");
			}else{
				$noSJ = $no_surat.'/'.$sj[1].'/'.$sj[2].'/'.$sj[3].'/'.$sj[4];
				$noSO = $no_surat.'/'.$so[1].'/'.$so[2].'/'.$so[3].'/'.$so[4];
				$noPKB = $no_surat.'/'.$pkb[1].'/'.$pkb[2];
				$noSurat = $no_surat.'/'.$sj[1];
				$thn = $sj[3].'/'.$sj[4];
				$cekSJ = $this->db->query("SELECT*FROM pl_box WHERE no_surat LIKE '$noSurat/%' AND no_surat LIKE '%/$thn'");
			}

			if($cekSJ->num_rows() == 0){
				$this->db->set('no_surat', $noSJ);
				$this->db->set('no_so', $noSO);
				$this->db->set('no_pkb', $noPKB);
				$this->db->where('no_po', $pl->no_po);
				$this->db->where('no_surat', $pl->no_surat);
				$this->db->where('no_pl_urut', $pl->no_pl_urut);
				$updateNO = $this->db->update('pl_box');
				$msg = 'BERHASIL!';
			}else{
				$updateNO = false;
				$msg = 'NOMER SJ SUDAH TERPAKAI!';
			}
		}else{
			$updateNO = false;
			$msg = 'SUDAH CETAK SURAT JALAN!';
		}

		return [
			'data' => $updateNO,
			'msg' => $msg,
		];
	}

	function sjBalek()
	{
		$id = $_POST["iidd"];
		$tgl_balek = $_POST["tgl_balek"];

		if($tgl_balek == ''){
			$data = false;
			$msg = "PILIH TANGGAL SJ BALIK!";
		}else{
			$this->db->set('sj_blk', $tgl_balek);
			$this->db->where('id', $id);
			$data = $this->db->update('pl_box');
			$msg = "BERHASIL!";
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function noteSJ()
	{
		$id = $_POST["id"];
		$note = $_POST["no_te"];

		$this->db->set('note', $note);
		$this->db->where('id', $id);
		$data = $this->db->update('pl_box');
		$msg = "TAMBAH NOTE BERHASIL!";

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function addTimbangan()
	{
		$tgl = $_POST["tgl"];
		$urut = $_POST["urut"];
		$plat = $_POST["plat"];
		$supir = $_POST["supir"];
		$tb_truk = $_POST["tb_truk"];
		$timbangan = $_POST["timbangan"];

		// CEK DATA TIMBANGAN
		$qTimb = $this->db->query("SELECT*FROM m_jembatan_timbang WHERE urut_t='$urut' AND tgl_t='$tgl' GROUP BY urut_t,tgl_t");

		if($qTimb->num_rows() == 0 && ($supir == "" || $timbangan < 0 || $timbangan == 0 || $tb_truk == "" || $timbangan == "")){
			$data = false; $result = false; $msg = 'HARAP LENGKAPI DATA!';
		}else if($qTimb->num_rows() == 0 && $tb_truk == $timbangan){
			$data = false; $result = false; $msg = 'BERAT TRUK TIDAK BOLEH SAMA DENGAN BERAT BERSIH!';
		}else if($qTimb->num_rows() == 0 && $tb_truk < $timbangan){
			$data = false; $result = false; $msg = 'BERAT TRUK HARUS LEBIH BESAR DARI BERAT BERSIH!';
		}else{
			// KELUAR
			$now = date("Y-m-d");
			if($now == $tgl){
				$date_keluar = date("Y-m-d H:i:s");
			}else{
				$k_detik = strtotime($tgl) + rand(1, 60); // 1 menit
				$k_jam = $k_detik + 7200; // 2 jam
				$k_rand = $k_jam + rand(28800, 57600); // 8 pagi - 4 sore
				$date_keluar = date("Y-m-d H:i:s", $k_rand);
			}
			// DATE MASUK
			$detik = strtotime($date_keluar) - rand(1, 60); // 1 menit
			$jam = $detik - 3600; // 1 jam
			$rand = $jam - rand(60, 1800); // 1 menit - 30 menit
			$date_masuk = date("Y-m-d H:i:s", $rand);
			// CATATAN
			$getCatatan = $this->db->query("SELECT p.*,c.nm_pelanggan FROM pl_box p
			INNER JOIN m_pelanggan c ON p.id_perusahaan=c.id_pelanggan
			WHERE p.tgl='$tgl' AND p.no_pl_urut='$urut' AND p.no_kendaraan='$plat'
			GROUP BY p.id_perusahaan ORDER BY c.nm_pelanggan");
			$catatan = '';
			if($getCatatan->num_rows() == 1){
				$catatan .= $getCatatan->row()->nm_pelanggan;
			}else{
				$i = 0;
				foreach($getCatatan->result() as $c){
					$i++;
					$catatan .= $c->nm_pelanggan;
					if($getCatatan->num_rows() != $i){
						$catatan .= ' ';
					}
				}
			}

			($qTimb->num_rows() == 0) ? $no_timbangan = $this->m_fungsi->urut_transaksi('TIMBANGAN').'/TIMB'.'/'.date('Y') : $no_timbangan = $qTimb->row()->no_timbangan;
			$berat_kotor = $tb_truk - $timbangan;
			// DATA
			$data = array(
				'no_timbangan' => $no_timbangan,
				'id_pelanggan' => null,
				'input_t' => 'CORR',
				'suplier' => 'PT. PRIMA PAPER INDONESIA',
				'alamat' => 'Timang Kulon, Wonokerto, Wonogiri',
				'no_polisi' => $plat,
				'date_masuk' => $date_masuk,
				'date_keluar' => $date_keluar,
				'nm_barang' => 'KARTON BOX',
				'berat_kotor' => $berat_kotor,
				'berat_truk' => $tb_truk,
				'berat_bersih' => $timbangan,
				'potongan' => 0,
				'catatan' => $catatan,
				'nm_penimbang' => 'Feri S',
				'nm_sopir' => $supir,
				'keterangan' => 'KIRIM',
				'permintaan' => 'KIRIMAN',
				'urut_t' => $urut,
				'tgl_t' => $tgl,
				'pilih_po' => 'TIDAK',
			);
			// INSERT - UPDATE
			if($qTimb->num_rows() == 0){
				$result = $this->db->insert("m_jembatan_timbang", $data);
				$msg = 'insert';
			}else{
				$this->db->where("urut_t", $urut);
				$this->db->where("tgl_t", $tgl);
				if($tb_truk == 0 && $timbangan == 0){
					$result = $this->db->delete("m_jembatan_timbang");
					$msg = 'delete';
				}else{
					$result = $this->db->update("m_jembatan_timbang", $data);
					$msg = 'update';
				}
			}
		}
		// RETURN
		return [
			'data' => $data,
			'result' => $result,
			'msg' => $msg,
		];
	}

	function insertSuratJalanJasa($i_no_surat = '', $i_opsi = '')
	{
		if($i_no_surat == '' && $i_opsi == ''){
			$no_surat = $_POST["no_surat"];
			$opsi = $_POST["opsi"];
		}else{
			$no_surat = $i_no_surat;
			$opsi = $i_opsi;
		}
		
		// CEK
		$cek = $this->db->query("SELECT*FROM m_jasa WHERE no_surat='$no_surat'");
		// GET DATA PL
		if($opsi == 'cor'){
			$pl = $this->db->query("SELECT*FROM pl_box WHERE no_surat='$no_surat' GROUP BY no_surat")->row();
		}
		if($opsi == 'lam'){
			$pl = $this->db->query("SELECT*FROM pl_laminasi WHERE no_surat='$no_surat' GROUP BY no_surat")->row();
		}
		if($cek->num_rows() == 0){
			$no = explode('/',$no_surat);
			if($opsi == 'cor'){
				$tahun = $no[3];
				$db_jasa = $this->db->query("SELECT*FROM m_jasa WHERE no_jasa LIKE '%/$tahun'")->num_rows();
				$jasa = str_pad($db_jasa+1, 3, "0", STR_PAD_LEFT);
				$no_jasa = 'JASA/'.$jasa.'/PPI'.'/'.$no[2].'/'.$tahun;
				$jns = 'CORR';

				$pl = $this->db->query("SELECT*FROM pl_box WHERE no_surat='$no_surat' GROUP BY no_surat")->row();
				$data = array(
					'no_surat' => $no_surat,
					'tgl' => $pl->tgl,
					'no_po' => $pl->no_po,
					'no_jasa' => $no_jasa,
					'urut' => $pl->no_pl_urut,
					'id_pl_box' => $pl->id,
					'jenis' => $jns,
				);
				$insert = $this->db->insert('m_jasa', $data);
			}
			if($opsi == 'lam'){
				$str_len = strlen($no_surat);
				($str_len == 12) ? $tahun = $no[1] : $tahun = $no[3];
				$db_jasa = $this->db->query("SELECT*FROM m_jasa WHERE no_jasa LIKE '%/$tahun/LAMINASI' ORDER BY id DESC");
				if($db_jasa->num_rows() == 0){
					$no2 = 0;
				}else{
					$noJasa = explode('/', $db_jasa->row()->no_jasa);
					$no2 = $noJasa[1];
				}
				$jasa = str_pad($no2 + 1, 3, "0", STR_PAD_LEFT);
				$no_jasa = 'JASA/'.$jasa.'/PPI'.'/'.$tahun.'/LAMINASI';
				$jns = 'LAMINASI';

				$pl = $this->db->query("SELECT*FROM pl_laminasi WHERE no_surat='$no_surat'");
				foreach($pl->result() as $r){
					$data = array(
						'no_surat' => $no_surat,
						'tgl' => $r->tgl,
						'no_po' => $r->no_po,
						'no_jasa' => $no_jasa,
						'urut' => $r->no_pl_urut,
						'id_pl_box' => $r->id,
						'jenis' => $jns,
					);
					$insert = $this->db->insert('m_jasa', $data);
				}
			}
		}else{
			$data = false;
			$insert = false;
			// GET DATA
			$no_jasa = $this->db->query("SELECT*FROM m_jasa WHERE no_surat='$no_surat' LIMIT 1")->row()->no_jasa;
		}

		return [
			'insert' => $insert,
			'data' => $data,
			'no_jasa' => $no_jasa,
		];
	}

	function cUkuranKualitas()
	{
		$id_rk = $_POST["id_rk"];
		$c_uk = $_POST["c_uk"];
		$c_kl = $_POST["c_kl"];
		$opsi = $_POST["opsi"];
		
		// GET RENCANA KIRIM
		$rk = $this->db->query("SELECT*FROM m_rencana_kirim WHERE id_rk='$id_rk'")->row();

		if($opsi == "UK"){
			$set = "c_uk";
			$ket = $c_uk;
		}else{
			$set = "c_kl";
			$ket = $c_kl;
		}
		$this->db->set($set, ($ket == 1) ? 0 : 1);
		// $this->db->where("rk_tgl", $rk->rk_tgl);
		// $this->db->where("id_produk", $rk->id_produk);
		// $this->db->where("rk_urut", $rk->rk_urut);
		$this->db->where("id_rk", $id_rk);
		$result = $this->db->update("m_rencana_kirim");

		return [
			'rk' => $rk,
			'data' => $result,
		];
	}

	function slctAlamatKirim()
	{
		$id_pl = $_POST["id_pl"];
		$plh_alamat = $_POST["plh_alamat"];

		$tambahan = $this->db->query("SELECT*FROM m_pelanggan_alamat WHERE id='$plh_alamat'")->row();

		// id_alamat_tmbh
		$this->db->set('pl_attn', ($plh_alamat == '') ? null : $tambahan->b_attn);
		$this->db->set('pl_kepada', ($plh_alamat == '') ? null : $tambahan->b_nm_pelanggan);
		$this->db->set('pl_alamat', ($plh_alamat == '') ? null : $tambahan->b_alamat);
		$this->db->set('id_alamat_tmbh', ($plh_alamat == '') ? null : $plh_alamat);
		$this->db->where('id', $id_pl);
		$data = $this->db->update('pl_box');
		$msg = "BERHASIL EDIT ALAMAT KIRIM!";

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function addDStoRK()
	{
		$id_rk = $_POST["id_rk"];
		$id_dev = $_POST["id_dev"];
		$opsi = $_POST["opsi"];

		if($opsi == 'Y'){
			$sys = $this->db->query("SELECT*FROM trs_dev_sys WHERE id_dev='$id_dev'")->row();
			$this->db->set('dev_urut', $sys->urut);
			$this->db->set('dev_id', $id_dev);
			$this->db->where("id_rk", $id_rk);
			$rk = $this->db->update("m_rencana_kirim");
		}else{
			$this->db->set('dev_urut', $id_dev);
			$this->db->set('dev_id', null);
			$this->db->where("id_rk", $id_rk);
			$rk = $this->db->update("m_rencana_kirim");
		}

		$rencKirim = $this->db->query("SELECT*FROM m_rencana_kirim WHERE id_rk='$id_rk'")->row();

		return [
			'id_rk' => $id_rk,
			'id_dev' => $id_dev,
			'data' => $rk,
			'rencKirim' => $rencKirim,
		];
	}

	function addTimbtoDS()
	{
		$tgl_kirim = $_POST["tgl_kirim"];
		$urutpl = $_POST["urutpl"];
		$urutds = $_POST["urutds"];

		$qTimb = $this->db->query("SELECT*FROM m_jembatan_timbang WHERE urut_t='$urutpl' AND tgl_t='$tgl_kirim' GROUP BY urut_t,tgl_t")->row();

		$this->db->set('timb_tgl', $qTimb->tgl_t);
		$this->db->set('timb_urut', $qTimb->urut_t);
		$this->db->where('urut', $urutds);
		$this->db->where('eta', $tgl_kirim);
		$data = $this->db->update('trs_dev_sys');

		$rencKirim = $this->db->query("SELECT*FROM m_rencana_kirim WHERE rk_tgl='$tgl_kirim' AND rk_urut='$urutpl' LIMIT 1")->row();

		return [
			'data' => $data,
			'rencKirim' => $rencKirim,
		];
	}

	//

	function simpanCartLaminasi()
	{
		foreach($this->cart->contents() as $r){
			$id_m_produk_lm = $r["options"]["id_m_produk_lm"];
			$id_pelanggan_lm = $r["options"]["id_pelanggan_lm"];
			$id_po_lm = $r["options"]["id_po"];
			$id_po_dtl = $r["options"]["id_dtl"];

			$cek = $this->db->query("SELECT SUM(qty_muat) AS jml_muat FROM m_rk_laminasi
			WHERE id_m_produk_lm='$id_m_produk_lm' AND id_pelanggan_lm='$id_pelanggan_lm' AND id_po_lm='$id_po_lm' AND id_po_dtl='$id_po_dtl'
			AND rk_status='Open' AND rk_urut='0'
			GROUP BY id_m_produk_lm, id_pelanggan_lm, id_po_lm, id_po_dtl, rk_status, rk_urut");

			if($cek->num_rows() == 0){
				$data = array(
					'id_m_produk_lm' => $r["options"]["id_m_produk_lm"],
					'id_pelanggan_lm' => $r["options"]["id_pelanggan_lm"],
					'id_po_lm' => $r["options"]["id_po"],
					'id_po_dtl' => $r["options"]["id_dtl"],
					'rk_no_po' => $r["options"]["no_po_lm"],
					'qty_muat' => $r["options"]["muat"],
					'rk_status' => 'Open',
					'rk_urut' => 0,
				);
				$insertRK = $this->db->insert('m_rk_laminasi', $data);
			}else{
				$this->db->set('qty_muat', $r["options"]["muat"] + $cek->row()->jml_muat);
				$this->db->where('id_m_produk_lm', $id_m_produk_lm);
				$this->db->where('id_pelanggan_lm', $id_pelanggan_lm);
				$this->db->where('id_po_lm', $id_po_lm);
				$this->db->where('id_po_dtl', $id_po_dtl);
				$this->db->where('rk_status', 'Open');
				$this->db->where('rk_urut', 0);
				$insertRK = $this->db->update('m_rk_laminasi');
			}
		}

		return [
			'insertRK' => $insertRK,
		];
	}

	function kirimSJLaminasi()
	{
		$id_pelanggan_lm = $_POST["id_pelanggan_lm"];
		$id_hub = $_POST["id_hub"];
		$jenis_lm = $_POST["opsi"];
		$tgl = $_POST["tgl"];
		$attn = $_POST["attn"];
		$alamat_kirim = $_POST["alamat_kirim"];
		$no_telp = $_POST["no_telp"];
		$no_kendaraan = $_POST["no_kendaraan"];
		$supir = $_POST["supir"];
		$ekspedisi = $_POST["ekspedisi"];
		if($attn == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'ATTN TIDAK BOLEH KOSONG!';
		}else if($alamat_kirim == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'ALAMAT KIRIM TIDAK BOLEH KOSONG!';
		}else if($no_telp == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'NO. TELP TIDAK BOLEH KOSONG!';
		}else if($no_kendaraan == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'NOMER KENDARAAN TIDAK BOLEH KOSONG!';
		}else if($supir == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'SUPIR TIDAK BOLEH KOSONG!';
		}else if($ekspedisi == ''){
			$data = false; $insertPL = false; $updateIDPL = false;
			$msg = 'EKSPEDISI TIDAK BOLEH KOSONG!';
		}else{
			// CARI NOMER SURAT JALAN BEDASARKAN HUB
			$tahun = substr($tgl,2,2);
			$romawi = $this->m_fungsi->blnRomami($tgl);
			if(($id_hub == 0 || $id_hub == 7) && $jenis_lm == "PPI"){
				$noSJ = $this->db->query("SELECT*FROM pl_laminasi WHERE no_surat LIKE '%/$tahun/LM' ORDER BY no_surat DESC LIMIT 1");
				($noSJ->num_rows() == 0) ? $no = 0 : $no = substr($noSJ->row()->no_surat,0,6);
				$no_surat = str_pad($no+1, 6, "0", STR_PAD_LEFT).'/'.$tahun.'/LM';
			}else{
				$hub = $this->db->query("SELECT aka FROM m_hub WHERE id_hub='$id_hub'")->row();
				if($jenis_lm == "PPI"){
					$w_sj = '/'.$hub->aka.'/'.$tahun;
					$w_hb = "";
				}
				if($jenis_lm == "PEKALONGAN"){
					$w_sj = '/'.$tahun;
					$w_hb = "AND l.no_surat LIKE '%/PKL/%'";
				}
				$noSJ = $this->db->query("SELECT*FROM pl_laminasi l WHERE l.no_surat LIKE '%$w_sj' $w_hb ORDER BY l.no_surat DESC LIMIT 1");
				if($noSJ->num_rows() == 0){
					$no = 0;
				}else{
					($jenis_lm == "PEKALONGAN") ? $no = substr($noSJ->row()->no_surat,0,3) : $no = substr($noSJ->row()->no_surat,3,3);
				}
				if($jenis_lm == "PPI"){
					$no_surat = 'LM/'.str_pad($no+1, 3, "0", STR_PAD_LEFT).'/'.$hub->aka.'/'.$tahun;
				}
				if($jenis_lm == "PEKALONGAN"){
					$no_surat = str_pad($no+1, 3, "0", STR_PAD_LEFT).'/PKL'.'/'.$romawi.'/'.$tahun;
				}
			}
			// UPDATE RK URUT
			$cekUrut = $this->db->query("SELECT*FROM m_rk_laminasi rk INNER JOIN trs_po_lm p ON p.id=rk.id_po_lm WHERE rk.rk_tgl='$tgl' AND p.jenis_lm='$jenis_lm' GROUP BY rk.rk_urut DESC LIMIT 1");
			if($jenis_lm == "PPI"){
				($cekUrut->num_rows() == 0) ? $rk_urut = 1 : $rk_urut = $cekUrut->row()->rk_urut + 1;
			}
			if($jenis_lm == "PEKALONGAN"){
				($cekUrut->num_rows() == 0) ? $rk_urut = 100 : $rk_urut = $cekUrut->row()->rk_urut + 1;
			}
			// INSERT KE PACKING LIST
			$no_po = $this->db->query("SELECT rk.* FROM m_rk_laminasi rk
			INNER JOIN trs_po_lm p ON p.id=rk.id_po_lm
			WHERE rk.id_pelanggan_lm='$id_pelanggan_lm' AND p.id_hub='$id_hub' AND rk.rk_urut='0' GROUP BY rk.rk_no_po");
			foreach($no_po->result() as $r){
				$pl = array(
					'id_perusahaan' => $r->id_pelanggan_lm,
					'tgl' => $tgl,
					'no_surat' => $no_surat,
					'attn_pl' => $attn,
					'alamat_pl' => $alamat_kirim,
					'no_telp_pl' => $no_telp,
					'supir' => $supir,
					'ekspedisi' => $ekspedisi,
					'no_kendaraan' => $no_kendaraan,
					'no_po' => $r->rk_no_po,
					'sj' => 'Open',
					'sj_blk' => NULL,
					'pajak' => NULL,
					'no_pl_inv' => 0,
					'no_pl_urut' => $rk_urut,
					'cetak_sj' => 'not',
				);
				$insertPL = $this->db->insert('pl_laminasi', $pl);
			}
			// UPDATE ID PL DI RENCANA KIRIM
			if($insertPL){
				$cekPL = $this->db->query("SELECT*FROM pl_laminasi WHERE id_perusahaan='$id_pelanggan_lm' AND tgl='$tgl' AND no_pl_urut='$rk_urut'");
				foreach($cekPL->result() as $c){
					$this->db->set('id_pl_lm', $c->id);
					$this->db->set('rk_tgl', $tgl);
					$this->db->set('rk_status', 'Close');
					$this->db->set('rk_urut', $rk_urut);
					$this->db->where('id_pelanggan_lm', $c->id_perusahaan);
					$this->db->where('rk_tgl', null);
					$this->db->where('rk_no_po', $c->no_po);
					$this->db->where('rk_urut', 0);
					$updateIDPL = $this->db->update('m_rk_laminasi');
				}
			}
			$data = true;
			$msg = 'OK';
		}
		return [
			'insertPL' => $insertPL,
			'updateIDPL' => $updateIDPL,
			'msg' => $msg,
			'data' => $data,
		];
	}

	//

	function simpanInvLam()
	{
		$id_header = $_POST["h_id_header"];
		$tgl_invoice = $_POST["tgl_invoice"];
		$tgl_sj = $_POST["tgl_sj"];
		$no_surat_jalan = $_POST["no_surat_jalan"];
		$tgl_jatuh_tempo = $_POST["tgl_jatuh_tempo"];
		$id_pelanggan_lm = $_POST["h_id_pelanggan_lm"];
		$kepada = $_POST["kepada"];
		$alamat = $_POST["alamat"];
		$pilihan_bank = $_POST["pilihan_bank"];
		$statusInput = $_POST["statusInput"];

		// QUERY UTAMA
		$q = $this->db->query("SELECT l.no_surat,po.jenis_lm FROM m_rk_laminasi rk
		INNER JOIN pl_laminasi l ON rk.id_pl_lm=l.id AND rk.rk_urut=l.no_pl_urut AND rk.rk_no_po=l.no_po AND rk.rk_tgl=l.tgl AND rk.id_pelanggan_lm=l.id_perusahaan
		INNER JOIN trs_po_lm po ON rk.id_po_lm=po.id
		WHERE l.no_surat='$no_surat_jalan'
		GROUP BY l.no_surat")->row();

		$tahun = substr($tgl_sj,2,2);
		$noSJ = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE no_invoice LIKE '%/$tahun/LM' AND jenis_lm='$q->jenis_lm' ORDER BY no_invoice DESC LIMIT 1");
		if($q->jenis_lm == "PEKALONGAN"){
			($noSJ->num_rows() == 0) ? $no = 0 : $no = substr($noSJ->row()->no_invoice, 8, 3);
			$no_invoice = 'INV-PKL/'.str_pad($no+1, 3, "0", STR_PAD_LEFT).'/'.$tahun;
			($statusInput == 'insert') ? $no_inv = $_POST["no_invoice"] : $no_inv = substr($_POST["no_invoice"], 8, 3);
		}
		if($q->jenis_lm == "PPI"){
			($noSJ->num_rows() == 0) ? $no = 0 : $no = substr($noSJ->row()->no_invoice, 4, 6);
			$no_invoice = 'INV/'.str_pad($no+1, 6, "0", STR_PAD_LEFT).'/'.$tahun.'/LM';
			($statusInput == 'insert') ? $no_inv = $_POST["no_invoice"] : $no_inv = substr($_POST["no_invoice"], 4, 6);
		}

		if($no_inv == '' || $no_inv < 0 || (strlen("'.$no_inv.'") < 6 && $q->jenis_lm == "PPI")){
			$data = false; $insert = false; $detail = false; $no_pl_inv = false;
			$msg = 'NOMER INVOICE TIDAK BOLEH KOSONG!';
		}else if($tgl_invoice == "" || $no_inv == "" || $tgl_jatuh_tempo == "" || $kepada == "" || $alamat == "" || $pilihan_bank == ""){
			$data = false; $insert = false; $detail = false; $no_pl_inv = false;
			$msg = 'HARAP LENGKAPI FORM!';
		}else{
			if($statusInput == 'insert'){
				$data = array(
					'tgl_invoice' => $tgl_invoice,
					'tgl_surat_jalan' => $tgl_sj,
					'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
					'id_pelanggan_lm' => $id_pelanggan_lm,
					'jenis_lm' => $q->jenis_lm,
					'no_surat' => $no_surat_jalan,
					'no_invoice' => $no_invoice,
					'attn_lam_inv' => $kepada,
					'alamat_lam_inv' => $alamat,
					'bank' => $pilihan_bank,
					'acc_admin' => 'Y',
					'time_admin' => date('Y-m-d H:i:s'),
				);
				if($q->jenis_lm == "PPI"){
					$this->db->set('status_inv', 'Open');
					$this->db->set('acc_owner', 'N');
				}
				if($q->jenis_lm == "PEKALONGAN"){
					$this->db->set('status_inv', 'Approve');
					$this->db->set('acc_owner', 'Y');
					$this->db->set('time_owner', date('Y-m-d H:i:s'));
					$this->db->set('ket_owner', 'PEKALONGAN');
				}
				$insert = $this->db->insert('invoice_laminasi_header', $data);
				
				if($insert){
					$p = $this->db->query("SELECT rk.*,i.*,dtl.*,rk.id AS id_rk_lam,po.jenis_lm FROM m_rk_laminasi rk
					INNER JOIN pl_laminasi l ON rk.id_pl_lm=l.id AND rk.rk_urut=l.no_pl_urut AND rk.rk_no_po=l.no_po AND rk.rk_tgl=l.tgl AND rk.id_pelanggan_lm=l.id_perusahaan
					INNER JOIN trs_po_lm po ON rk.id_po_lm=po.id
					INNER JOIN trs_po_lm_detail dtl ON rk.id_po_dtl=dtl.id
					INNER JOIN m_produk_lm i ON rk.id_m_produk_lm=i.id_produk_lm
					WHERE l.no_surat='$no_surat_jalan'
					ORDER BY rk.rk_no_po,i.nm_produk_lm,i.ukuran_lm,i.isi_lm,i.jenis_qty_lm");
					foreach($p->result() as $r){
						if($r->jenis_qty_lm == 'pack'){
							$qty = $r->pack_lm;
						}else if($r->jenis_qty_lm == 'ikat'){
							$qty = $r->ikat_lm;
						}else{
							$qty = $r->kg_lm;
						}
						($r->jenis_lm == "PEKALONGAN") ? $total = 0 : $total = ($qty * $r->qty_muat) * $r->harga_pori_lm;;
						$this->db->set('id_rk_lm', $r->id_rk_lam);
						$this->db->set('id_produk_lm', $r->id_produk_lm);
						$this->db->set('id_po_dtl', $r->id_po_dtl);
						$this->db->set('no_surat', $no_surat_jalan);
						$this->db->set('no_invoice', $no_invoice);
						$this->db->set('total', $total);
						$detail = $this->db->insert('invoice_laminasi_detail');
					}
					if($detail){
						$this->db->set('no_pl_inv', 1);
						$this->db->where('no_surat', $no_surat_jalan);
						$no_pl_inv = $this->db->update('pl_laminasi');
					}
					$msg = 'insert!';
				}
			}else{
				$data = array(
					'tgl_invoice' => $tgl_invoice,
					'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
					'attn_lam_inv' => $kepada,
					'alamat_lam_inv' => $alamat,
					'edit_admin' => date('Y-m-d H:i:s'),
				);
				$this->db->where('id', $id_header);
				$insert = $this->db->update('invoice_laminasi_header', $data);
				$detail = true;
				$no_pl_inv = true;
				$msg = 'update!';
			}
		}

		return [
			'data' => $data,
			'insert' => $insert,
			'detail' => $detail,
			'no_pl_inv' => $no_pl_inv,
			'msg' => $msg,
		];
	}

	function returInvLaminasi()
	{
		$id_dtl = $_POST["id_dtl"];
		$retur_qty = $_POST["retur_qty"];
		$qty_order = $_POST["qty_order"];

		if($retur_qty < 0){
			$data = false; $data2 = false; $msg = 'QTY RETUR TIDAK BOLEH KOSONG!';
		}else if($retur_qty > $qty_order){
			$data = false; $data2 = false; $msg = 'QTY RETUR LEBIH DARI QTY ORDER!';
		}else{
			$r = $this->db->query("SELECT i.*,r.qty_muat,d.retur_qty,l.harga_pori_lm,d.total,d.no_invoice,d.harga_pkl FROM invoice_laminasi_detail d
			INNER JOIN m_rk_laminasi r ON d.id_rk_lm=r.id
			INNER JOIN m_produk_lm i ON d.id_produk_lm=i.id_produk_lm
			INNER JOIN trs_po_lm_detail l ON d.id_po_dtl=l.id
			WHERE d.id='$id_dtl'")->row();
			if($r->jenis_lm == "PEKALONGAN"){
				$qty = $r->pack_x;
				$harga = $r->harga_pkl;
			}
			if($r->jenis_lm == "PPI"){
				if($r->jenis_qty_lm == 'pack'){
					$qty = $r->pack_lm;
				}else if($r->jenis_qty_lm == 'ikat'){
					$qty = $r->ikat_lm;
				}else{
					$qty = $r->kg_lm;
				}
				$harga = $r->harga_pori_lm;
			}
			$total = (($qty * $r->qty_muat) - $retur_qty) * $harga;
			$this->db->set('retur_qty', ($retur_qty == "") ? 0 : $retur_qty);
			$this->db->set('total', $total);
			$this->db->where('id', $id_dtl);
			$data = $this->db->update('invoice_laminasi_detail');

			if($data){
				// CEK JIKA MINUS
				$d = $this->db->query("SELECT SUM(total) AS total FROM invoice_laminasi_detail WHERE no_invoice='$r->no_invoice' GROUP BY no_invoice")->row();
				$qDisc = $this->db->query("SELECT SUM(hitung) AS disc FROM invoice_laminasi_disc WHERE no_invoice='$r->no_invoice' GROUP BY no_invoice");
				($qDisc->num_rows() == 0) ? $disc = 0 : $disc = $qDisc->row()->disc;
				$total_dtl = $d->total - $disc;
				if($total_dtl < 0){
					$total2 = ($qty * $r->qty_muat) * $harga;
					$this->db->set('retur_qty', 0);
					$this->db->set('total', $total2);
					$this->db->where('id', $id_dtl);
					$data2 = $this->db->update('invoice_laminasi_detail');
					$msg = 'TOTAL TIDAK BOLEH MINUS!';
				}else{
					$data2 = false;
					$msg = 'BERHASIL TAMBAH QTY RETUR!';
				}
			}
		}

		return [
			'data' => $data,
			'data2' => $data2,
			'msg' => $msg,
		];
	}

	function hargaInvLaminasi()
	{
		$id_dtl = $_POST["id_dtl"];
		$harga = $_POST["harga"];

		if($harga == 0 || $harga < 0){
			$data = false; $msg = 'HARGA TIDAK BOLEH KOSONG!';
		}else{
			$r = $this->db->query("SELECT i.*,r.qty_muat,d.retur_qty,l.harga_pori_lm,d.total,d.no_invoice FROM invoice_laminasi_detail d
			INNER JOIN m_rk_laminasi r ON d.id_rk_lm=r.id
			INNER JOIN m_produk_lm i ON d.id_produk_lm=i.id_produk_lm
			INNER JOIN trs_po_lm_detail l ON d.id_po_dtl=l.id
			WHERE d.id='$id_dtl'")->row();
			$total = (($r->pack_x * $r->qty_muat) - $r->retur_qty) * $harga;
			$this->db->set('harga_pkl', $harga);
			$this->db->set('total', $total);
			$this->db->where('id', $id_dtl);
			$data = $this->db->update('invoice_laminasi_detail');
			$msg = 'OK!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function btnVerifInvLaminasi()
	{
		$id_header = $_POST["h_id_header"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id_header'")->row();
		
		if($header->status_bayar == 'BELUM BAYAR' && $_POST["aksi"] == 'Y'){
			$result = false; $msg = 'BELUM MELAKUKAN PEMBAYARAN!';
		}else if($header->status_bayar == 'NYICIL' && $_POST["aksi"] == 'Y'){
			$result = false; $msg = 'PEMBAYARAN BELUM LUNAS!';
		}else if($_POST["ket_laminasi"] == '' && ($_POST["aksi"] == 'H' || $_POST["aksi"] == 'R')){
			$result = false; $msg = 'KETERANGAN TIDAK BOLEH KOSONG!';
		}else{
			if($_POST["aksi"] == 'H' || $_POST["aksi"] == 'N'){
				$status = 'Open';
			}else if($_POST["aksi"] == 'R'){
				$status = 'Reject';
			}else{
				$status = 'Approve';
			}

			if($_POST["aksi"] == 'N'){
				$ket = null;
			}else if($_POST["aksi"] == 'Y' && $_POST["ket_laminasi"] == ''){
				$ket = 'OK!';
			}else{
				$ket = $_POST["ket_laminasi"];
			}

			$this->db->set('status_inv', $status);
			$this->db->set('acc_owner', $_POST["aksi"]);
			$this->db->set('time_owner', ($_POST["aksi"] == 'N') ? null : date('Y-m-d H:i:s'));
			$this->db->set('acc_by', $this->session->userdata('username'));
			$this->db->set('ket_owner', $ket);
			$this->db->where('id', $_POST["h_id_header"]);
			$result = $this->db->update('invoice_laminasi_header');
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $result,
			'msg' => $msg,
		];
	}

	function addDisc()
	{
		$no_invoice = $_POST["no_invoice"];
		$dc_opsi = $_POST["dc_opsi"];
		$persen = $_POST["persen"];
		$hari = $_POST["hari"];
		$rupiah = $_POST["rupiah"];
		$ball = $_POST["ball"];
		$hitung = $_POST["hitung"];
		$total = $_POST["total"];

		$cek = $this->db->query("SELECT*FROM invoice_laminasi_disc WHERE no_invoice='$no_invoice' AND opsi='$dc_opsi'");

		if($total < 0 || $total == ''){
			$result = false; $msg = 'NGAWUR!';
		}else if($dc_opsi == 'DISCOUNT' && ($persen == 0 || $persen == '' || $hari == 0 || $hari == '')){
			$result = false; $msg = 'HARAP LENGKAPI DATA!';
		}else if($dc_opsi == 'BIAYA BONGKAR' && ($rupiah == 0 || $rupiah == '')){
			$result = false; $msg = 'HARAP LENGKAPI DATA!';
		}else if($dc_opsi == 'POTONG KARUNG' && ($rupiah == 0 || $rupiah == '' || $ball == 0 || $ball == '')){
			$result = false; $msg = 'HARAP LENGKAPI DATA!';
		}else if($cek->num_rows() > 0){
			$result = false; $msg = 'DATA SUDAH ADA!';
		}else{
			$data = array(
				'no_invoice' => $no_invoice,
				'opsi' => $dc_opsi,
				'persen' => $persen,
				'hari' => $hari,
				'rupiah' => $rupiah,
				'ball' => $ball,
				'hitung' => $hitung,
			);
			$result = $this->db->insert('invoice_laminasi_disc', $data);
			$msg = 'OK!';
		}

		return [
			'result' => $result,
			'msg' => $msg,
		];
	}

	function hapusDisc()
	{
		$id = $_POST["id"];
		$this->db->where('id', $id);
		$data = $this->db->delete('invoice_laminasi_disc');
		return [
			'data' => $data,
		];
	}

	function hapusInvoiceLaminasi()
	{
		$id = $_POST["id"];
		$cek = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id' AND status_inv='Approve' AND acc_owner='Y'")->num_rows();
		$data = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id'")->row();

		if($cek == 0){
			$this->db->where('no_invoice', $data->no_invoice);
			$header = $this->db->delete('invoice_laminasi_header');
			if($header){
				$this->db->where('no_invoice', $data->no_invoice);
				$detail = $this->db->delete('invoice_laminasi_detail');
				if($detail){
					$this->db->where('no_invoice', $data->no_invoice);
					$disc = $this->db->delete('invoice_laminasi_disc');
					if($disc){
						$this->db->set('no_pl_inv', 0);
						$this->db->where('no_surat', $data->no_surat);
						$no_pl_inv = $this->db->update('pl_laminasi');
						if($no_pl_inv){
							$this->db->where('no_invoice', $data->no_invoice);
							$this->db->delete('invoice_laminasi_bayar');
						}
					}
				}
			}
		}else{
			$header = false;
			$detail = false;
			$disc = false;
			$no_pl_inv = false;
		}

		return [
			'data' => $data,
			'header' => $header,
			'detail' => $detail,
			'disc' => $disc,
			'no_pl_inv' => $no_pl_inv,
		];
	}

	function rejectInvLam(){
		$opsi = $_POST["opsi"];
		$id_header = $_POST["id_header"];
		if($opsi == 'batal'){
			$this->db->set('status_bayar', 'BELUM BAYAR');
		}
		if($opsi == 'reject'){
			$this->db->set('status_bayar', 'REJECT');
		}
		$this->db->where('id', $id_header);
		$data = $this->db->update('invoice_laminasi_header');
		return [
			'data' => $data,
		];
	}

	function bayarInvoiceLaminasi()
	{
		$id_header = $this->input->post('lam_id');
		$tgl_bayar = $this->input->post('tgl_bayar');
		$input_bayar = str_replace('.', '', $this->input->post('input_bayar'));
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id_header'")->row();

		// FILE
		$config['upload_path'] = './assets/lam_inv_mutasi/';
		$config['allowed_types'] = 'jpg|jpeg|png|pdf';
		$config['max_size'] = 2048; // 2MB
		$config['overwrite'] = true;
		$thn = substr(date('Y'), 2, 2); $bln = date('m'); $date = date('d');
		$config['file_name'] = $thn.$bln.$date.'-'.$this->generateFileName();
		$this->load->library('upload',$config);
		$this->upload->initialize($config);

		if(!$this->upload->do_upload('lam_foto')) {
			$data = false; $bayar = false; $msg = 'UKURAN / FORMAT FILE TIDAK DIDUKUNG!';
		}else if($input_bayar < 0 || $input_bayar == 0 || $input_bayar == ''){
			$data = false; $bayar = false;
			$msg = 'PEMBAYARAN TIDAK BOLEH KOSONG!';
		}else if($tgl_bayar == ''){
			$data = false; $bayar = false;
			$msg = 'PILIH TANGGAL PEMBAYARAN!';
		}else if($tgl_bayar < $header->tgl_invoice){
			$data = false; $bayar = false;
			$msg = 'TGL. BAYAR LEBIH KECIL DARI TGL. INVOICE!';
		}else{
			if($this->upload->do_upload('lam_foto')){
				$gbrBukti = $this->upload->data();
				$filefoto = $gbrBukti['file_name'];
			}else{
				$filefoto = null;
			}
			$data = [
				'no_invoice' => $header->no_invoice,
				'tgl_bayar' => $tgl_bayar,
				'img_bayar' => $filefoto,
				'nominal_bayar' => $input_bayar,
				'add_time' => date('Y-m-d H:i:s'),
			];
			$bayar = $this->db->insert('invoice_laminasi_bayar', $data);
			if($bayar){
				$bayar2 = $this->db->query("SELECT SUM(nominal_bayar) AS bayarCuy FROM invoice_laminasi_bayar WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice")->row();
				$detail = $this->db->query("SELECT SUM(total) AS total FROM invoice_laminasi_detail WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice")->row();
				$qDisc = $this->db->query("SELECT SUM(hitung) AS disc FROM invoice_laminasi_disc WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice");
				($qDisc->num_rows() == 0) ? $disc = 0 : $disc = $qDisc->row()->disc;
				$total_disc = $detail->total - $disc;
				if($bayar2->bayarCuy == $total_disc){
					$this->db->set('status_bayar', 'LUNAS');
				}else{
					$this->db->set('status_bayar', 'NYICIL');
				}
				$this->db->where('id', $id_header);
				$this->db->update('invoice_laminasi_header');
			}
			$msg = 'BERHASIL!';
		}
		return [
			'data' => $data,
			'bayar' => $bayar,
			'msg' => $msg,
		];
	}

	function hapusBayarInvLam()
	{
		$id = $_POST["id"];
		$id_header = $_POST["id_header"];
		$cBayar = $this->db->query("SELECT*FROM invoice_laminasi_bayar WHERE id='$id'")->row();
		
		// HAPUS FILE
		if($cBayar->img_bayar != null){
			unlink("assets/lam_inv_mutasi/".$cBayar->img_bayar);
		}

		$this->db->where('id', $id);
		$data = $this->db->delete('invoice_laminasi_bayar');

		if($data){
			$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id_header'")->row();
			$bayar = $this->db->query("SELECT SUM(nominal_bayar) AS bayarCuy FROM invoice_laminasi_bayar WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice");
			$detail = $this->db->query("SELECT SUM(total) AS total FROM invoice_laminasi_detail WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice")->row();
			$qDisc = $this->db->query("SELECT SUM(hitung) AS disc FROM invoice_laminasi_disc WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice");
			($qDisc->num_rows() == 0) ? $disc = 0 : $disc = $qDisc->row()->disc;
			$total_disc = $detail->total - $disc;
			if($bayar->num_rows() == 0){
				$this->db->set('status_bayar', 'BELUM BAYAR');
			}else if($bayar->row()->bayarCuy == $total_disc){
				$this->db->set('status_bayar', 'LUNAS');
			}else{
				$this->db->set('status_bayar', 'NYICIL');
			}
			$this->db->where('id', $id_header);
			$this->db->update('invoice_laminasi_header');
		}
		return [
			'data' => $data,
		];
	}

	function hapusInvLamSJB()
	{
		$id_header = $_POST["id_header"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id_header'")->row();

		// HAPUS FILE
		$unLink = unlink("assets/lam_inv_sj_balik/".$header->img_sj_balik);

		if($unLink){
			$this->db->set('img_sj_balik', null);
			$this->db->set('inp_sj_balik', null);
			$this->db->where('id', $id_header);
			$data = $this->db->update('invoice_laminasi_header');
			$msg = 'BERHASIL HAPUS SJ BALIK!';
		}else{
			$data = false; $msg = 'TERJADI KESALAHAN!';
		}

		return [
			'id_header' => $id_header,
			'data' => $data,
			'msg' => $msg,
		];
	}

	function batalInvoiceLaminasi()
	{
		$id = $_POST["id"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id'")->row();
		// CEK JIKA SUDAH DI BUAT INVOICE JASA 
		$jasa = $this->db->query("SELECT*FROM invoice_jasa_header WHERE no_surat='$header->no_surat'")->num_rows();
		// CEK JURNAL SUDAH ADA
		$jurnal = $this->db->query("SELECT*FROM jurnal_d WHERE no_transaksi='$header->no_invoice' GROUP BY no_transaksi");
		if($jasa == 0 && $jurnal->num_rows() == 0){
			$this->db->where('id', $id);
			$this->db->set('acc_owner', 'N');
			$this->db->set('time_owner', null);
			$this->db->set('acc_by', null);
			$this->db->set('ket_owner', null);
			$data = $this->db->update('invoice_laminasi_header');
			$msg = "BERHASIL BATAL ACC OWNER!";
		}else if($jurnal->num_rows() != 0){
			$data = false;
			$msg = 'JURNAL SUDAH ADA!';
		}else{
			$data = false;
			$msg = "HAPUS DATA INVOICE JASA DAHULU!";
		}
		return [
			'header' => $header,
			'data' => $data,
			'msg' => $msg,
		];
	}

	function addJurnalInvLaminasi()
	{
		$id = $_POST["id"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id'")->row();
		$detail = $this->db->query("SELECT d.*,i.jenis_qty_lm,i.pack_lm,i.ikat_lm,i.kg_lm,rk.qty_muat FROM invoice_laminasi_detail d
		INNER JOIN m_rk_laminasi rk ON d.id_rk_lm=rk.id
		INNER JOIN m_produk_lm i ON d.id_produk_lm=i.id_produk_lm
		INNER JOIN trs_po_lm_detail p ON d.id_po_dtl=p.id
		WHERE d.no_invoice='$header->no_invoice'
		ORDER BY rk.rk_no_po,i.nm_produk_lm,i.ukuran_lm,i.isi_lm,i.jenis_qty_lm")->result();
		// DISKON
		$diskon = $this->db->query("SELECT SUM(hitung) AS disc FROM invoice_laminasi_disc WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice");
		($diskon->num_rows() == 0) ? $disc = 0 : $disc = $diskon->row()->disc;
		// CEK PO BAHAN BAKU
		$hargaBahan = $this->db->query("SELECT b.*,d.* FROM pl_laminasi p
		INNER JOIN trs_po_bhnbk_detail d ON p.no_po=d.kode_po
		INNER JOIN trs_po_bhnbk b ON b.no_po_bhn=d.no_po_bhn
		WHERE p.no_surat='$header->no_surat'
		ORDER BY b.hrg_bhn DESC LIMIT 1");
		// CEK JURNAL SUDAH ADA
		$jurnal = $this->db->query("SELECT*FROM jurnal_d WHERE no_transaksi='$header->no_invoice' GROUP BY no_transaksi");
		if($hargaBahan->num_rows() != 0 && $jurnal->num_rows() == 0){
			$sumTotal = 0;
			foreach($detail as $r){
				// PEMBELIAN BAHAN BAKU		
				$harga_bahan = $hargaBahan->row()->hrg_bhn;
				if($r->jenis_qty_lm == 'pack'){
					$qty = $r->pack_lm;
					$retur = round($r->retur_qty);
				}else if($r->jenis_qty_lm == 'ikat'){
					$qty = $r->ikat_lm;
					$retur = round($r->retur_qty);
				}else{
					$qty = $r->kg_lm;
					$retur = round($r->retur_qty,2);
				}
				$ton = ((($qty * $r->qty_muat) - $retur) / $qty) * 50;
				$bb = round($ton / 0.75);
				$nominal_bahan = $bb * $harga_bahan;
				add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.05', 'Penggunaan Bahan Baku', $nominal_bahan, 0);
				add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.06', 'Penggunaan Bahan Baku', 0, $nominal_bahan);
				add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.05', 'Pembelian Bahan Baku', 0, $nominal_bahan);
				add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '5.01', 'Pembelian Bahan Baku', $nominal_bahan, 0);
				// STOK BAHAN BAKU
				stok_bahanbaku($header->no_invoice, $header->bank, $header->tgl_invoice, 'HUB', 0, $bb, 'KELUAR DENGAN INVs', 'KELUAR', $r->id_produk_lm);
				$sumTotal += $r->total;
			}
			// PENDAPATAN DAN PAJAK PENDAPATAN
			$pendapatan = $sumTotal - $disc;
			$pajak_pendapatan = ($pendapatan * 0.5) / 100;
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.03', 'Pendapatan', $pendapatan, 0);
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '4.01', 'Pendapatan', 0, $pendapatan);
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '6.37', 'Pajak Pendapatan', $pajak_pendapatan, 0);
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '2.01.04', 'Pajak Pendapatan', 0, $pajak_pendapatan);
			$data = true;
			$msg = 'BERHASIL TAMBAH JURNAL!';
		}else if($jurnal->num_rows() != 0){
			$data = false;
			$msg = 'JURNAL SUDAH ADA!';
		}else{
			$data = false;
			$msg = 'PO BAHAN BAKU BELUM ADA!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'header' => $header,
			'detail' => $detail,
			'hargaBahan' => ($hargaBahan->num_rows() != 0) ? $hargaBahan->row()->hrg_bhn : '',
		];
	}

	function batalJurnalInvLaminasi()
	{
		$id = $_POST["id"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id'")->row();
		// DELETE JURNAL
		$this->db->where('no_transaksi', $header->no_invoice);
		$delJurnal = $this->db->delete('jurnal_d');
		// DELETE STOK BAHAN BAKU
		$this->db->where('no_transaksi', $header->no_invoice);
		$delBB = $this->db->delete('trs_stok_bahanbaku');
		if($delJurnal && $delBB){
			$data = true;
			$msg = 'BERHASIL BATAL JURNAL DAN STOK BB!';
		}else{
			$data = false;
			$msg = 'TERJADI KESALAHAN!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'header' => $header,
		];
	}

	function bayarJurnalInvLaminasi()
	{
		$id = $_POST["id"];
		$header = $this->db->query("SELECT*FROM invoice_laminasi_header WHERE id='$id'")->row();
		// CEK JURNAL SUDAH ADA
		$jurnal = $this->db->query("SELECT*FROM jurnal_d WHERE no_transaksi='$header->no_invoice' GROUP BY no_transaksi")->num_rows();
		// CEK PEMBAYARAN
		$debet = $this->db->query("SELECT*FROM jurnal_d WHERE no_transaksi='$header->no_invoice' AND kode_rek='1.01.02' AND debet!='0' AND kredit='0' GROUP BY no_transaksi")->num_rows();
		$kredit = $this->db->query("SELECT*FROM jurnal_d WHERE no_transaksi='$header->no_invoice' AND kode_rek='1.01.03' AND debet='0' AND kredit!='0' GROUP BY no_transaksi")->num_rows();

		if($jurnal != 0 && ($debet == 0 || $kredit == 0)){
			$bayar = $this->db->query("SELECT SUM(nominal_bayar) AS bayarCuy FROM invoice_laminasi_bayar WHERE no_invoice='$header->no_invoice' GROUP BY no_invoice")->row();
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.02', 'Pembayaran Invoice Laminasi', $bayar->bayarCuy, 0);
			add_jurnal($header->bank, $header->tgl_invoice, $header->no_invoice, '1.01.03', 'Pembayaran Invoice Laminasi', 0, $bayar->bayarCuy);
			$data = true;
			$msg = 'BERHASIL BAYAR JURNAL!';
		}else if($debet != 0 || $kredit != 0){
			$data = false;
			$msg = 'DATA PEMBAYARAN JURNAL SUDAH ADA!';
		}else{
			$data = false;
			$msg = 'JURNAL DAN BB KOSONG!';
		}

		return [
			'jurnal' => $jurnal,
			'debet' => $debet,
			'kredit' => $kredit,
			'data' => $data,
			'msg' => $msg,
			'header' => $header,
		];
	}

	//

	function simpanInvJasa()
	{
		$h_id_header = $_POST["h_id_header"];
		$tgl_invoice = $_POST["tgl_invoice"];
		$pilih_transaksi = $_POST["pilih_transaksi"];
		$tgl_sj = $_POST["tgl_sj"];
		$no_surat_jalan = $_POST["no_surat_jalan"];
		// $no_invoice = $_POST["no_invoice"];
		$tgl_jatuh_tempo = $_POST["tgl_jatuh_tempo"];
		$h_id_hub = $_POST["h_id_hub"];
		$kepada = $_POST["kepada"];
		$alamat = $_POST["alamat"];
		$pilihan_bank = $_POST["pilihan_bank"];
		$opsi = $_POST["opsi"];
		$statusInput = $_POST["statusInput"];

		$tahun = substr($tgl_sj,2,2);
		$bulan = substr($tgl_sj,5,2);
		$noSJ = $this->db->query("SELECT*FROM invoice_jasa_header WHERE no_invoice LIKE '%/$tahun' AND transaksi='$opsi' ORDER BY no_invoice DESC LIMIT 1");
		if($opsi == "CORRUGATED"){
			($noSJ->num_rows() == 0) ? $no = 0 : $no = substr($noSJ->row()->no_invoice, 3, 6);
			$no_invoice = 'JP/'.str_pad($no+1, 6, "0", STR_PAD_LEFT).'/'.$bulan.'/'.$tahun;
		}
		if($opsi == "LAMINASI"){
			($noSJ->num_rows() == 0) ? $no = 0 : $no = substr($noSJ->row()->no_invoice, 6, 4);
			$no_invoice = 'JP/LM/'.str_pad($no+1, 4, "0", STR_PAD_LEFT).'/'.$bulan.'/'.$tahun;
		}

		// ($statusInput == 'insert') ? $no_inv = $_POST["no_invoice"] : $no_inv = substr($_POST["no_invoice"], 3, 6);
		$no_inv = $_POST["no_invoice"];
		// if($no_inv == 000000 || $no_inv == '000000' || $no_inv == '' || $no_inv < 0 || ($opsi == "CORRUGATED" && strlen("'.$no_inv.'") < 6)){
		if($no_inv == ''){
			$data = false; $insert = false; $detail = false; $no_pl_jasa = false;
			$msg = 'NOMER INVOICE TIDAK BOLEH KOSONG! '.$no_inv;
		}else if($tgl_invoice == "" || $no_inv == "" || $tgl_jatuh_tempo == "" || $kepada == "" || $alamat == "" || $pilihan_bank == "" || $pilih_transaksi == ""){
			$data = false; $insert = false; $detail = false; $no_pl_jasa = false;
			$msg = 'HARAP LENGKAPI FORM!';
		}else{
			if($statusInput == 'insert'){
				$data = array(
					'tgl_invoice' => $tgl_invoice,
					'tgl_surat_jalan' => $tgl_sj,
					'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
					'transaksi' => $pilih_transaksi,
					'id_hub' => $h_id_hub,
					'no_surat' => $no_surat_jalan,
					'no_invoice' => $no_invoice,
					'kepada_jasa_inv' => $kepada,
					'alamat_jasa_inv' => $alamat,
					'bank' => $pilihan_bank,
				);
				$insert = $this->db->insert('invoice_jasa_header', $data);
				
				if($insert){
					// CORRUGATED
					if($opsi == "CORRUGATED"){
						$isi = $this->db->query("SELECT r.*,p.*,i.*,d.qty AS fix_qty,d.retur_qty AS fix_retur,d.hasil AS fix_hasil,i.kategori AS kate FROM m_rencana_kirim r
						INNER JOIN pl_box p ON r.id_pl_box=p.id AND r.rk_urut=p.no_pl_urut
						INNER JOIN m_produk i ON r.id_produk=i.id_produk
						INNER JOIN m_jasa s ON p.tgl=s.tgl AND p.no_pl_urut=s.urut AND p.id=s.id_pl_box
						INNER JOIN invoice_detail d ON p.no_surat=d.no_surat AND s.no_surat=d.no_surat AND d.id_produk_simcorr=i.id_produk
						INNER JOIN invoice_header h ON d.no_invoice=h.no_invoice
						WHERE p.no_surat='$no_surat_jalan' GROUP BY r.id_pelanggan,r.id_produk,r.rk_kode_po ORDER BY p.no_po,i.nm_produk");
						foreach($isi->result() as $r){
							$this->db->set('id_produk', $r->id_produk);
							$this->db->set('no_surat', $no_surat_jalan);
							$this->db->set('no_invoice', $no_invoice);
							$this->db->set('no_po', $r->no_po);
							$this->db->set('qty_muat', $r->fix_hasil);
							$this->db->set('harga', 0);
							$this->db->set('total', 0);
							$detail = $this->db->insert('invoice_jasa_detail');
						}
						if($detail){
							$this->db->set('no_pl_jasa', 1);
							$this->db->where('no_surat', $no_surat_jalan);
							$no_pl_jasa = $this->db->update('pl_box');
						}
					}
					// LAMINASI
					if($opsi == "LAMINASI"){
						$isi = $this->db->query("SELECT r.*,i.*,t.*,d.* FROM m_rk_laminasi r
						INNER JOIN pl_laminasi p ON r.id_pl_lm=p.id AND r.rk_urut=p.no_pl_urut AND r.rk_no_po=p.no_po
						INNER JOIN m_jasa j ON j.urut=r.rk_urut AND j.id_pl_box=r.id_pl_lm AND j.tgl=r.rk_tgl
						INNER JOIN m_produk_lm i ON r.id_m_produk_lm=i.id_produk_lm
						INNER JOIN trs_po_lm_detail t ON r.rk_no_po=t.no_po_lm AND r.id_m_produk_lm=t.id_m_produk_lm
						INNER JOIN invoice_laminasi_header h ON p.tgl=h.tgl_surat_jalan AND p.no_surat=h.no_surat
						INNER JOIN invoice_laminasi_detail d ON d.no_surat=h.no_surat AND d.no_invoice=h.no_invoice AND d.id_produk_lm=r.id_m_produk_lm
						WHERE p.no_surat='$no_surat_jalan' AND p.no_pl_jasa='0' AND h.acc_owner='Y'
						GROUP BY r.rk_no_po,i.nm_produk_lm,i.ukuran_lm,i.isi_lm,i.jenis_qty_lm");
						foreach($isi->result() as $r){
							if($r->jenis_qty_lm == 'pack'){
								$qty = $r->pack_lm;
								$retur = round($r->retur_qty);
							}else if($r->jenis_qty_lm == 'ikat'){
								$qty = $r->ikat_lm;
								$retur = round($r->retur_qty);
							}else{
								$qty = $r->kg_lm;
								$retur = round($r->retur_qty,2);
							}
							$muat = (($qty * $r->qty_muat) - $retur) / $qty;
							$this->db->set('id_produk', $r->id_produk_lm);
							$this->db->set('no_surat', $no_surat_jalan);
							$this->db->set('no_invoice', $no_invoice);
							$this->db->set('no_po', $r->no_po_lm);
							$this->db->set('qty_muat', $muat);
							$this->db->set('harga', 0);
							$this->db->set('total', 0);
							$detail = $this->db->insert('invoice_jasa_detail');
						}
						if($detail){
							$this->db->set('no_pl_jasa', 1);
							$this->db->where('no_surat', $no_surat_jalan);
							$no_pl_jasa = $this->db->update('pl_laminasi');
						}
					}
					$msg = 'insert!';
				}
			}else{
				$data = array(
					'tgl_invoice' => $tgl_invoice,
					'tgl_jatuh_tempo' => $tgl_jatuh_tempo,
					// 'attn_lam_inv' => $kepada,
					// 'alamat_lam_inv' => $alamat,
					'bank' => $pilihan_bank,
					'edit_admin' => date('Y-m-d H:i:s'),
				);
				$this->db->where('id', $h_id_header);
				$insert = $this->db->update('invoice_jasa_header', $data);
				$detail = true;
				$no_pl_jasa = true;
				$msg = 'update!';
			}
		}

		return [
			'data' => $data,
			'insert' => $insert,
			'detail' => $detail,
			'no_pl_jasa' => $no_pl_jasa,
			'msg' => $msg,
		];
	}

	function btnVerifInvJasa()
	{
		if($_POST["ket_jasa"] == '' && ($_POST["aksi"] == 'H' || $_POST["aksi"] == 'R')){
			$result = false; $header = false; $detail = false;
		}else{
			if($_POST["aksi"] == 'H' || $_POST["aksi"] == 'N'){
				$status = 'Open';
			}else if($_POST["aksi"] == 'R'){
				$status = 'Reject';
			}else{
				$status = 'Approve';
			}
			if($_POST["aksi"] == 'N'){
				$ket = null;
			}else if($_POST["aksi"] == 'Y' && $_POST["ket_jasa"] == ''){
				$ket = 'OK!';
			}else{
				$ket = $_POST["ket_jasa"];
			}
			$this->db->set('status_inv', $status);
			$this->db->set('acc_owner', $_POST["aksi"]);
			$this->db->set('time_owner', ($_POST["aksi"] == 'N') ? null : date('Y-m-d H:i:s'));
			$this->db->set('ket_owner', $ket);
			$this->db->where('id', $_POST["h_id_header"]);
			$result = $this->db->update('invoice_jasa_header');
			// INSERT INVOICE BELI
			$id = $_POST["h_id_header"];
			if($result && $_POST["aksi"] == 'Y'){
				// GET INVOICE JASA
				$jasa = $this->db->query("SELECT*FROM invoice_jasa_header WHERE id='$id'")->row();
				$tanggal = explode('-', $jasa->tgl_invoice);
				$tahun = $tanggal[0];
				$bulan = $tanggal[1];
				$c_no_inv = $this->m_fungsi->urut_transaksi('INV_BELI_PPN_PPH');
				$m_no_inv = 'INV/PA/'.$c_no_inv.'/'.$bulan.'/'.$tahun;
				$data_header = array(
					'no_inv_beli' => $m_no_inv,
					'no_inv_maklon' => $jasa->no_invoice,
					'tgl_inv_beli' => $jasa->tgl_invoice,
					'id_hub' => $jasa->id_hub,
					'id_supp' => 1,
					'diskon' => 0,
					'pajak' => 'PPN_PPH',
					'ket' => '-',
					'acc_owner' => 'N',
				);
				$header = $this->db->insert('invoice_header_beli', $data_header);
				if($header){
					if($jasa->transaksi == "CORRUGATED"){
						$dtl = $this->db->query("SELECT d.*,i.*,h.transaksi FROM invoice_jasa_detail d
						INNER JOIN invoice_jasa_header h ON d.no_surat=h.no_surat AND d.no_invoice=h.no_invoice
						INNER JOIN m_produk i ON d.id_produk=i.id_produk
						WHERE h.id='$id'
						ORDER BY d.no_po,i.nm_produk");
					}
					if($jasa->transaksi == "LAMINASI"){
						$dtl = $this->db->query("SELECT d.*,i.*,h.transaksi FROM invoice_jasa_detail d
						INNER JOIN invoice_jasa_header h ON d.no_surat=h.no_surat AND d.no_invoice=h.no_invoice
						INNER JOIN m_produk_lm i ON d.id_produk=i.id_produk_lm
						WHERE h.id='$id' AND i.jenis_qty_lm!='kg'
						ORDER BY d.no_po,i.nm_produk_lm,i.ukuran_lm,i.isi_lm,i.jenis_qty_lm");
					}
					foreach($dtl->result() as $d){
						$data_detail = array(				
							'no_inv_beli' => $m_no_inv,
							'transaksi' => $d->transaksi.' | '.$d->no_surat.' | '.$d->no_invoice.' | '.$d->id_produk,
							'jns_beban' => '5.04',
							'nominal' => $d->total,
						);
						$detail = $this->db->insert('invoice_detail_beli', $data_detail);
					}
				}else{
					$detail = false;
				}
			}else{
				$header = false; $detail = false;
			}
		}
		return [
			'result' => $result,
			'header' => $header,
			'detail' => $detail,
		];
	}

	function editHargaJasa()
	{
		$id_dtl = $_POST["id_dtl"];
		$harga = $_POST["harga"];
		$total = $_POST["total"];
		if($harga == 0 || $total == 0 || $harga == "" || $total == ""){
			$data = false;
		}else{
			$this->db->set('harga', $harga);
			$this->db->set('total', $total);
			$this->db->where('id', $id_dtl);
			$data = $this->db->update('invoice_jasa_detail');
		}
		return [
			'data' => $data,
		];
	}

	function hapusInvoiceJasa()
	{
		$id = $_POST["id"];
		$data = $this->db->query("SELECT*FROM invoice_jasa_header WHERE id='$id'")->row();
		$this->db->where('no_invoice', $data->no_invoice);
		$header = $this->db->delete('invoice_jasa_header');
		if($header){
			$this->db->where('no_invoice', $data->no_invoice);
			$detail = $this->db->delete('invoice_jasa_detail');
			if($detail){
				$this->db->set('no_pl_jasa', 0);
				$this->db->where('no_surat', $data->no_surat);
				($data->transaksi == "CORRUGATED") ? $pl = 'pl_box' : $pl = 'pl_laminasi';
				$no_pl_jasa = $this->db->update($pl);
			}
		}
		return [
			'data' => $data,
			'header' => $header,
			'detail' => $detail,
			'no_pl_jasa' => $no_pl_jasa,
		];
	}

	function batalInvoiceJasa()
	{
		$id = $_POST["id"];
		$header = $this->db->query("SELECT*FROM invoice_jasa_header WHERE id='$id'")->row();
		$beli_header = $this->db->query("SELECT*FROM invoice_header_beli WHERE no_inv_maklon='$header->no_invoice'")->row();
		if($beli_header->acc_owner != 'Y'){
			// DELETE INVOICE DETAIL BELI
			$this->db->where('no_inv_beli', $beli_header->no_inv_beli);
			$delInvDtlBeli = $this->db->delete('invoice_detail_beli');
			// DELETE INVOICE HEADER BELI
			$this->db->where('no_inv_maklon', $header->no_invoice);
			$delInvHdrBeli = $this->db->delete('invoice_header_beli');
			// UDPATE ACC INVOICE HEADER JASA
			$this->db->where('id', $id);
			$this->db->set('acc_owner', 'N');
			$this->db->set('time_owner', null);
			$this->db->set('ket_owner', null);
			$updInvHdrJasa = $this->db->update('invoice_jasa_header');
			if($delInvDtlBeli && $delInvHdrBeli && $updInvHdrJasa){
				$data = true;
				$msg = 'BATAL ACC OWNER BERHASIL!';
			}else{
				$data = false;
				$msg = 'delInvDtlBeli = '.$delInvDtlBeli.' | delInvHdrBeli = '.$delInvHdrBeli.' | updInvHdrJasa = '.$updInvHdrJasa;
			}
		}else{
			$data = false;
			$msg = 'BATAL ACC DATA INVOICE PEMBELIAN DAHULU!';
		}
		return [
			'header' => $header,
			'beli_header' => $beli_header,
			'data' => $data,
			'msg' => $msg,
		];
	}

	//

	function simpanDebitNote()
	{
		$id_dn = $_POST["id_dn"];
		$tgl_debit_note = $_POST["tgl_debit_note"];
		$transaksi = $_POST["transaksi"];
		$ketentuan = $_POST["ketentuan"];
		$tgl_jatuh_tempo = $_POST["tgl_jatuh_tempo"];
		$no_po = $_POST["no_po"];
		$tagih_ke = $_POST["tagih_ke"];
		$statusInput = $_POST["statusInput"];
		if($statusInput == 'insert'){
			// NOMER DEBIT
			$tahun = substr($tgl_debit_note,2,2);
			$q = $this->db->query("SELECT*FROM debit_note_header WHERE jenis_dn='$transaksi' AND no_dn LIKE '%/$tahun' ORDER BY no_dn DESC LIMIT 1");
			($q->num_rows() == 0) ? $no = 0 : $no = substr($q->row()->no_dn, 6, 3);
			if($transaksi == 'CORRUGATED'){
				$no_debit = 'DN/BX/'.str_pad($no+1, 3, "0", STR_PAD_LEFT).'/'.$tahun;
			}
			if($transaksi == 'LAMINASI'){
				$no_debit = 'DN/LM/'.str_pad($no+1, 3, "0", STR_PAD_LEFT).'/'.$tahun;
			}
			// HEADER
			$header = array(
				'tgl_dn' => $tgl_debit_note,
				'jenis_dn' => $transaksi,
				'no_dn' => $no_debit,
				'ket_dn' => $ketentuan,
				'jt_dn' => $tgl_jatuh_tempo,
				'po_dn' => $no_po,
				'tagih_dn' => $tagih_ke,
			);
			$i_header = $this->db->insert('debit_note_header', $header);
			// DETAIL
			if($i_header){
				foreach($this->cart->contents() as $r){
					$detail = array(
						'no_dn' => $no_debit,
						'des_dn' => $r['options']['deskripsi'],
						'qty_dn' => $r['options']['qty'],
						'harga_dn' => $r['options']['harga'],
						'jumlah_dn' => $r['options']['total'],
					);
					$i_detail = $this->db->insert('debit_note_detail', $detail);
				}
			}
			if($i_header && $i_detail){
				$data = true;
				$msg = 'BERHASIL SIMPAN DEBIT NOTE!';
			}else{
				$data = false;
				$msg = 'TERJADI KESALAHAN!';
			}
		}
		if($statusInput == 'update'){
			if($tgl_debit_note == "" || $transaksi == "" || $ketentuan == "" || $tgl_jatuh_tempo == "" || $no_po == "" || $tagih_ke == ""){
				$data = false;
				$msg = 'HARAP LENGKAPI FORM!';
			}else{
				$header = array(
					'tgl_dn' => $tgl_debit_note,
					'ket_dn' => $ketentuan,
					'jt_dn' => $tgl_jatuh_tempo,
					'po_dn' => $no_po,
					'tagih_dn' => $tagih_ke,
				);
				$this->db->where('id_dn', $id_dn);
				$data = $this->db->update('debit_note_header', $header);
				$msg = 'BERHASIL EDIT DEBIT NOTE!';
			}
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function tambahItemDN()
	{
		$id_dn = $_POST["id_dn"];
		$deskripsi = $_POST["deskripsi"];
		$qty = $_POST["qty"];
		$harga = $_POST["harga"];
		$total = $_POST["total"];
		if($deskripsi == ""){
			$data = false;
			$msg = 'HARAP LENGKAPI FORM!';
		}else if($qty == 0 || $qty == "" || $qty < 0 || $harga == 0 || $harga == "" || $harga < 0 || $total == 0 || $total == "" || $total < 0){
			$data = false;
			$msg = 'QTY, HARGA, TOTAL TIDAK BOLEH KOSONG!';
		}else{
			$header = $this->db->query("SELECT*FROM debit_note_header WHERE id_dn='$id_dn'")->row();
			$detail = array(
				'no_dn' => $header->no_dn,
				'des_dn' => $deskripsi,
				'qty_dn' => $qty,
				'harga_dn' => $harga,
				'jumlah_dn' => $total,
			);
			$data = $this->db->insert('debit_note_detail', $detail);
			$msg = 'BERHASIL TAMBAH ITEM DEBIT NOTE!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function hapusItemDN()
	{
		$id_dn = $_POST["id_dn"];
		$id_dtl = $_POST["id_dtl"];
		// DELETE DETAIL
		$this->db->where('id', $id_dtl);
		$del_dtl = $this->db->delete('debit_note_detail');
		if($del_dtl){
			$header = $this->db->query("SELECT*FROM debit_note_header WHERE id_dn='$id_dn'")->row();
			$detail = $this->db->query("SELECT*FROM debit_note_detail WHERE no_dn='$header->no_dn'")->num_rows();
			// DELETE HEADER JIKA DETAIL DATANYA KOSONG
			if($detail == 0){
				$this->db->where('id_dn', $id_dn);
				$del_header = $this->db->delete('debit_note_header');
			}else{
				$del_header = false;
			}
		}
		return [
			'del_header' => $del_header,
			'del_dtl' => $del_dtl,
			'detail' => $detail,
		];
	}

	function hapusDebitNote()
	{
		$id_dn = $_POST["id_dn"];
		$header = $this->db->query("SELECT*FROM debit_note_header WHERE id_dn='$id_dn'")->row();
		// HAPUS DETAIL
		$this->db->where('no_dn', $header->no_dn);
		$del_dtl = $this->db->delete('debit_note_detail');
		if($del_dtl){
			// HAPUS HEADER
			$this->db->where('id_dn', $id_dn);
			$del_header = $this->db->delete('debit_note_header');
		}
		if($del_dtl && $del_header){
			$data = true;
			$msg = 'BERHASIL HAPUS DATA DEBIT NOTE!';
		}else{
			$data = false;
			$msg = 'TERJADI KESALAHAN!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function verifDebitNote()
	{
		$id_dn = $_POST["id_dn"];
		$this->db->where('id_dn', $id_dn);
		$this->db->set('verif_dn', 'Y');
		$this->db->set('verif_time', date('Y-m-d H:i:s'));
		$this->db->set('verif_by', $this->session->userdata('username'));
		$data = $this->db->update('debit_note_header');
		return [
			'data' => $data,
		];
	}

	function addJurnalDebitNote()
	{
		$id_dn = $_POST["id"];
		$header = $this->db->query("SELECT*FROM debit_note_header WHERE id_dn='$id_dn'")->row();
		$subTotal = 0;
		if($header->kd_akun == null || $header->kd_kelompok == null){
			$data = false;
			$msg = 'HARAP PILIH JURNAL DAHULU!';
		}else{
			$detail = $this->db->query("SELECT*FROM debit_note_detail WHERE no_dn='$header->no_dn' ORDER BY des_dn");
			foreach($detail->result() as $r){
				$subTotal += $r->jumlah_dn;
			}
			$kode = $this->db->query("SELECT*FROM m_kode_kelompok WHERE kd_akun='$header->kd_akun' AND kd_kelompok='$header->kd_kelompok'")->row();
			add_jurnal($header->tagih_dn, $header->tgl_dn, $header->no_dn, $header->kd_akun.'.'.$header->kd_kelompok, $kode->nm_kelompok, $subTotal, 0);
			add_jurnal($header->tagih_dn, $header->tgl_dn, $header->no_dn, '2.01.01', 'Hutang Usaha DN', 0, $subTotal);
			add_jurnal($header->tagih_dn, $header->tgl_dn, $header->no_dn, '2.01.01', 'Hutang Usaha DN', $subTotal, 0);
			add_jurnal($header->tagih_dn, $header->tgl_dn, $header->no_dn, '1.01.02', 'Pembayaran Debit Note', 0, $subTotal);
			$data = true;
			$msg = 'BERHASIL TAMBAH JURNAL!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
			'subTotal' => $subTotal,
		];
	}

	function batalJurnalDebitNote()
	{
		$id_dn = $_POST["id"];
		$header = $this->db->query("SELECT*FROM debit_note_header WHERE id_dn='$id_dn'")->row();
		// DELETE JURNAL
		$this->db->where('no_transaksi', $header->no_dn);
		$delJurnal = $this->db->delete('jurnal_d');
		if($delJurnal){
			$data = true;
			$msg = 'BERHASIL BATAL JURNAL!';
		}else{
			$data = false;
			$msg = 'TERJADI KESALAHAN!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function editDbNoteJurnal()
	{
		$id_dn = $_POST["id_dn"];
		$opt_jurnal = $_POST["opt_jurnal"];
		$kdakun = $_POST["kdakun"];
		$kdkelompok = $_POST["kdkelompok"];
		if($opt_jurnal == ''){
			$data = false; $msg = 'HARAP PILIH JURNAL!';
		}else{
			$this->db->where('id_dn', $id_dn);
			$this->db->set('kd_akun', $kdakun);
			$this->db->set('kd_kelompok', $kdkelompok);
			$data = $this->db->update('debit_note_header');
			$msg = 'BERHASIL!';
		}
		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	//

	function simpanTimbangan_2()
	{
		$thn = date('Y');
		$no_timbangan   = $this->m_fungsi->urut_transaksi('TIMBANGAN').'/TIMB'.'/'.$thn;
		// $rowloop        = $this->input->post('plh_input');
		// for($loop = 0; $loop <= $rowloop+1; $loop++)
		// {
		// 	$data_detail = array(
		// 		'no_timbangan'   => $no_timbangan,
		// 		'id_item'   => $this->input->post('item_po['.$loop.']'),
		// 		'berat_bahan'   => str_replace('.','',$this->input->post('qty['.$loop.']')),
		// 	);
		// 	$result_detail = $this->db->insert('m_jembatan_timbang_d', $data_detail);
		// }

		$status_input = $this->input->post('sts_input');
		if($status_input == 'add')
		{
			$data_header = array(
				'input_t'     	 => $this->input->post('plh_input'),
				'no_timbangan'   => $no_timbangan,
				'id_pelanggan'   => $this->input->post('cust'),
				'keterangan'     => $this->input->post('jns'),
				'nm_penimbang'   => $this->input->post('penimbang'),
				'permintaan'     => $this->input->post('permintaan'),
				'suplier'        => $this->input->post('supplier'),
				'date_masuk'     => $this->input->post('masuk'),
				'alamat'         => $this->input->post('alamat'),
				'date_keluar'    => $this->input->post('keluar'),
				'no_polisi'      => $this->input->post('nopol'),
				'berat_kotor'    => str_replace('.','',$this->input->post('b_kotor')),
				'nm_barang'      => $this->input->post('barang'),
				'berat_truk'     => str_replace('.','',$this->input->post('berat_truk')),
				'nm_sopir'       => $this->input->post('sopir'),
				'berat_bersih'   => str_replace('.','',$this->input->post('berat_bersih')),
				'catatan'        => $this->input->post('cttn'),
				'potongan'       => str_replace('.','',$this->input->post('pot')),
				'urut_t'         => $this->input->post('urut_t'),
				'tgl_t'          => $this->input->post('tgl_t'),
				'pilih_po'       => $this->input->post('pilih_po'),
			);
		
			$result_header = $this->db->insert('m_jembatan_timbang', $data_header);	
				
		}else{

			$data_header = array(
				'input_t'     	 => $this->input->post('plh_input'),
				'no_timbangan'   => $this->input->post('no_timbangan'),
				'id_pelanggan'   => $this->input->post('cust'),
				'keterangan'     => $this->input->post('jns'),
				'nm_penimbang'   => $this->input->post('penimbang'),
				'permintaan'     => $this->input->post('permintaan'),
				'suplier'        => $this->input->post('supplier'),
				'date_masuk'     => $this->input->post('masuk'),
				'alamat'         => $this->input->post('alamat'),
				'date_keluar'    => $this->input->post('keluar'),
				'no_polisi'      => $this->input->post('nopol'),
				'berat_kotor'    => str_replace('.','',$this->input->post('b_kotor')),
				'nm_barang'      => $this->input->post('barang'),
				'berat_truk'     => str_replace('.','',$this->input->post('berat_truk')),
				'nm_sopir'       => $this->input->post('sopir'),
				'berat_bersih'   => str_replace('.','',$this->input->post('berat_bersih')),
				'catatan'        => $this->input->post('cttn'),
				'potongan'       => str_replace('.','',$this->input->post('pot')),
				'urut_t'         => $this->input->post('urut_t'),
				'tgl_t'          => $this->input->post('tgl_t'),
				'pilih_po'       => $this->input->post('pilih_po'),
			);
		
			
			$this->db->where('id_timbangan', $this->input->post('id_timbangan'));
			$result_header = $this->db->update('m_jembatan_timbang', $data_header);		
			
		}
		return $result_header;
	}

	function simpanTimbangan()
	{
		if($_POST["plh_input"] == "" || $_POST["permintaan"] == "" || $_POST["supplier"] == "" || $_POST["alamat"] == "" || $_POST["nopol"] == "" || $_POST["tgl_masuk"] == "" || $_POST["tgl_keluar"] == "" || $_POST["nm_barang"] == "" || $_POST["bb_kotor"] == "" || $_POST["bb_truk"] == "" || $_POST["bb_bersih"] == "" || $_POST["potongan"] == "" || $_POST["catatan"] == "" || $_POST["nm_penimbang"] == "" || $_POST["nm_supir"] == "" || $_POST["keterangan"] == ""){
			$result = false;
			$msg = 'HARAP LENGKAPI FORM!';
		}else{
			$data = [
				'input_t' => $_POST["plh_input"],
				'permintaan' => $_POST["permintaan"],
				'suplier' => $_POST["supplier"],
				'alamat' => $_POST["alamat"],
				'no_polisi' => $_POST["nopol"],
				'date_masuk' => $_POST["tgl_masuk"],
				'date_keluar' => $_POST["tgl_keluar"],
				'nm_barang' => $_POST["nm_barang"],
				'berat_kotor' => $_POST["bb_kotor"],
				'berat_truk' => $_POST["bb_truk"],
				'berat_bersih' => $_POST["bb_bersih"],
				'potongan' => $_POST["potongan"],
				'catatan' => $_POST["catatan"],
				'nm_penimbang' => $_POST["nm_penimbang"],
				'nm_sopir' => $_POST["nm_supir"],
				'keterangan' => $_POST["keterangan"],
				'urut_t' => $_POST["urut"],
				'tgl_t' => $_POST["tgl"],
			];
			if($_POST["opsiInput"] == 'insert'){
				$result = $this->db->insert('m_jembatan_timbang', $data);
				$msg = 'BERHASIL TAMBAH DATA!';
			}else{
				$this->db->where('id_timbangan', $_POST["id_timbangan"]);
				$result = $this->db->update('m_jembatan_timbang', $data);
				$msg = 'BERHASIL EDIT DATA!';
			}
		}
		return [
			'data' => $result,
			'msg' => $msg,
		];
	}

	function deleteTimbangan()
	{
		$this->db->where('id_timbangan', $_POST["id_timbangan"]);
		$data = $this->db->delete('m_jembatan_timbang');
		return [
			'data' => $data,
		];
	}

	//

	function update_invoice()
	{
		$id_inv         = $this->input->post('id_inv');
		$cek_inv        = $this->input->post('cek_inv2');
		$c_no_inv_kd    = $this->input->post('no_inv_kd');
		$c_no_inv       = $this->input->post('no_inv');
		$c_no_inv_tgl   = $this->input->post('no_inv_tgl');
		$m_no_inv = $c_no_inv_kd.''.$c_no_inv.''.$c_no_inv_tgl;

		$type           = $this->input->post('type_po2');
		$pajak          = $this->input->post('pajak2');
		$no_inv_old     = $this->input->post('no_inv_old');
		$disc 			= $this->input->post('disc_input');
		($disc == 0 || $disc == ""  || $disc < 0) ? $discount = 0 : $discount = $this->input->post('disc_input');

		$tgl_tempo = $this->input->post('tgl_tempo');
		$cekTempo = $this->db->query("SELECT no_invoice, DATEDIFF('$tgl_tempo' , CURDATE()) AS selisih FROM invoice_header WHERE id='$id_inv'")->row();
		($cekTempo->selisih > 0) ? $stts = 'Open' : $stts = 'Xp';

		// JIKA ADA POTONGAN
		$potList = $this->db->query("SELECT*FROM invoice_header_potongan WHERE no_invoice='$cekTempo->no_invoice' ORDER BY id");
		if($potList->num_rows() != 0){
			foreach($potList->result() as $zz){
				$this->db->set('no_invoice', $m_no_inv);
				$this->db->where('id', $zz->id);
				$this->db->update("invoice_header_potongan");
			}
		}

		$data_header = array(
			'no_invoice'         => $m_no_inv,
			'type'               => $type,
			'cek_inv'    		 => $cek_inv,
			'tgl_invoice'        => $this->input->post('tgl_inv'),
			'tgl_sj'             => $this->input->post('tgl_sj'),
			'pajak'              => $this->input->post('pajak2'),
			'inc_exc'            => $this->input->post('inc_exc'),
			'tgl_jatuh_tempo'    => $this->input->post('tgl_tempo'),
			'id_perusahaan'      => $this->input->post('id_perusahaan'),
			'kepada'             => $this->input->post('kpd'),
			'nm_perusahaan'      => $this->input->post('nm_perusahaan'),
			'alamat_perusahaan'  => $this->input->post('alamat_perusahaan'),
			'bank'  			 => $this->input->post('bank'),
			'acc_owner' 		 => 'N',
			'disc' 			     => $discount,			 
			'edit_user'          => $this->username,
			'edit_time'          => date("Y:m:d H:i:s"),
			'cek_global'		 => date("Y:m:d H:i:s"),
			'status_inv'         => $stts,
		);

		$result_header = $this->db->update("invoice_header", $data_header,
			array(
				'id' => $id_inv
			)
		);

		$cek_detail   = $this->db->query("SELECT*FROM invoice_header a
		join invoice_detail b on a.no_invoice=b.no_invoice
		where b.no_invoice='$m_no_inv' ")->result();
		foreach ( $cek_detail as $row ) 
		{
			if($row->type=='box' || $row->type=='sheet' )
			{
				// delete stok berjalan HUB
				$cek_po = $this->db->query("SELECT * FROM trs_po a 
				join trs_po_detail b on a.kode_po=b.kode_po 
				join m_produk c on b.id_produk=c.id_produk
				where b.kode_po in ('$row->no_po') and b.id_produk='$row->id_produk_simcorr'")->row();
				
				// delete jurnal
				del_jurnal( $m_no_inv );

				$del_stok    = $this->db->query("DELETE FROM trs_stok_bahanbaku WHERE no_transaksi='$m_no_inv' and id_hub='$cek_po->id_hub' and id_produk='$row->id_produk_simcorr' ");
				
			}
		}

		$tgl_sj           = $this->input->post('tgl_sj');
		$id_perusahaan    = $this->input->post('id_perusahaan');

		$query = $this->db->query("SELECT *FROM invoice_detail where no_invoice='$no_inv_old' ")->result();

		if ($type == 'roll') {
			$no = 1;
			foreach ( $query as $row ) {
				$harga_ok        = $this->input->post('hrg['.$no.']');
				$hasil_ok        = $this->input->post('hasil['.$no.']');
				$harga_inc       = $this->input->post('inc['.$no.']');
				$harga_inc1      = str_replace('.','',$harga_inc);

				$no_surat1       = $this->input->post('no_surat['.$no.']');
				$seset_ok        = $this->input->post('seset['.$no.']');
				$id_pl_roll      = $this->input->post('id_pl_roll['.$no.']');
				$id_inv_detail   = $this->input->post('id_inv_detail['.$no.']');
				$data = [					
					'no_invoice'   => $m_no_inv,
					'type'         => $type,
					'no_surat'     => $this->input->post('no_surat['.$no.']'),
					'nm_ker'       => $this->input->post('nm_ker['.$no.']'),
					'g_label'      => $this->input->post('g_label['.$no.']'),
					'width'        => $this->input->post('width['.$no.']'),
					'qty'          => $this->input->post('qty['.$no.']'),
					'retur_qty'    => $this->input->post('retur_qty['.$no.']'),
					'id_pl'        => $id_pl_roll,
					'harga'        => str_replace('.','',$harga_ok),
					'include'      => str_replace(',','.',$harga_inc1),
					'weight'       => $this->input->post('weight['.$no.']'),
					'seset'        => str_replace('.','',$seset_ok),
					'hasil'        => str_replace('.','',$hasil_ok),
					'no_po'        => $this->input->post('no_po['.$no.']'),
				];

				$result_rinci = $this->db->update("invoice_detail", $data,
					array(
						'id' => $id_inv_detail
					)
				);
				$no++;
			}
		}else{
			
			$no = 1;
			foreach ( $query as $row ) 
			{
				$harga_ok             = $this->input->post('hrg['.$no.']');
				$hasil_ok             = $this->input->post('hasil['.$no.']');
				
				$harga_inc            = $this->input->post('inc['.$no.']');
				$harga_inc1           = str_replace('.','',$harga_inc);

				$no_surat1            = $this->input->post('no_surat['.$no.']');
				$retur_qty_ok         = $this->input->post('retur_qty['.$no.']');
				$id_pl_roll           = $this->input->post('id_pl_roll['.$no.']');
				$id_inv_detail        = $this->input->post('id_inv_detail['.$no.']');
				$no_po                = $this->input->post('no_po['.$no.']');
				$id_produk_simcorr    = $this->input->post('id_produk_simcorr['.$no.']');

				$data = [					
					'no_invoice'           => $m_no_inv,
					'type'                 => $type,
					'no_surat'             => $this->input->post('no_surat['.$no.']'),
					'nm_ker'               => $this->input->post('item['.$no.']'),
					'id_produk_simcorr'    => $id_produk_simcorr,
					'g_label'              => $this->input->post('ukuran['.$no.']'),
					'kualitas'             => $this->input->post('kualitas['.$no.']'),
					'qty'                  => $this->input->post('qty['.$no.']'),
					'retur_qty'            => str_replace('.','',$retur_qty_ok),
					'id_pl'                => $id_pl_roll,
					'harga'                => str_replace('.','',$harga_ok),
					'include'              => str_replace(',','.',$harga_inc1),
					'hasil'                => str_replace('.','',$hasil_ok),
					'no_po'                => $no_po,
				];

				$result_rinci = $this->db->update("invoice_detail", $data,
					array(
						'id' => $id_inv_detail
					)
				);

				// HAPUS STOK
				$cek_po = $this->db->query("SELECT * FROM trs_po a 
				join trs_po_detail b on a.kode_po=b.kode_po 
				join m_produk c on b.id_produk=c.id_produk
				where b.kode_po in ('$no_po') and b.id_produk='$id_produk_simcorr'")->row();
				
				$del_stok    = $this->db->query("DELETE FROM trs_stok_bahanbaku WHERE no_transaksi='$m_no_inv' and id_hub='$cek_po->id_hub' and id_produk='$id_produk_simcorr' ");
				$no++;
			}
		}

		if($result_rinci){
			$query = $this->db->query("SELECT*FROM invoice_header where no_invoice ='$m_no_inv' ")->row();
			return $query->id;
		}else{
			return 0;

		}
	}

	function verif_inv()
	{
		$no_inv       = $this->input->post('no_inv');
		$acc          = $this->input->post('acc');
		$app          = "";
		
		$cek_detail   = $this->db->query("SELECT*,b.no_po as no_po FROM invoice_header a
		join invoice_detail b on a.no_invoice=b.no_invoice
		join trs_po c on b.no_po=c.kode_po
		join m_hub d on c.id_hub=d.id_hub
		where b.no_invoice='$no_inv' ")->result();

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{
			if($acc=='N')
			{				
				foreach ( $cek_detail as $row ) 
				{
					if($row->type=='box' || $row->type=='sheet' )
					{
						// input stok berjalan HUB
						$cek_po = $this->db->query("SELECT * FROM trs_po a 
						join trs_po_detail b on a.kode_po=b.kode_po 
						join m_produk c on b.id_produk=c.id_produk
						where b.kode_po in ('$row->no_po') and b.id_produk='$row->id_produk_simcorr'")->row();

						// pendapatan tanpa di kurangi retur
						$pendapatan       = ($row->harga*$row->qty);
						$pajak_pendapatan = ($row->harga*$row->qty)*0.5/100;
						
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.03','Pendapatan', $pendapatan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'4.01','Pendapatan', 0,$pendapatan);
						// pajak pendapatan
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'6.37','Pajak Pendapatan', $pajak_pendapatan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'2.01.04','Pajak Pendapatan', 0,$pajak_pendapatan);
						
						
						// pembelian bahan baku		
						$harga_bahan        = 2300;
						$ton_tanpa_retur    = ($row->hasil * $cek_po->berat_bersih);
						$bhn_bk_tanpa_retur = ($ton_tanpa_retur / 0.7);
						$nominal_bahan      = $bhn_bk_tanpa_retur*$harga_bahan;

						// $cek_po = $this->db->query(" hrd : $row->harga,<br> bb : $cek_po->berat_bersih <br> bhn bk  : $bhn_bk_tanpa_retur <br> $nominal_bahan x x")->row();

						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Penggunaan Bahan Baku',$nominal_bahan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.06','Penggunaan Bahan Baku',0, $nominal_bahan);

						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'5.01','Pembelian Bahan Baku', $nominal_bahan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Pembelian Bahan Baku', 0,$nominal_bahan);
						
						
						
						if($row->retur_qty > 0)
						{
							// retur pendapatan
							// $retur            = ($row->harga*$row->retur_qty);
							// $pajak_retur      = ($row->harga*$row->retur_qty)*0.5/100;
							
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'4.03','Retur Pendapatan', $retur, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.03','Retur Pendapatan', 0,$retur);
							// // pajak retur
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'2.01.04','Pajak Retur Pendapatan', $pajak_retur, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'6.37','Pajak Retur Pendapatan', 0,$pajak_retur);

							// // retur
							// $nominal_retur_bahan = ($row->retur_qty*$harga_bahan);

							// // retur jadi bahan baku
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'5.01','Retur Bahan Baku', $nominal_retur_bahan, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Retur Bahan Baku', 0,$nominal_retur_bahan);
						}
						
						// stok bahan setelah di kurangi retur
						$ton            = ($row->hasil * $cek_po->berat_bersih);
						$bhn_bk         = ($ton / 0.7);

						stok_bahanbaku($no_inv, $cek_po->id_hub, $row->tgl_invoice, 'HUB', 0, $bhn_bk, 'KELUAR DENGAN INVs', 'KELUAR', $row->id_produk_simcorr);
						
						
					}
				}
				$this->db->set("acc_admin", 'Y');
				$this->db->set("acc_owner", 'Y');
				$this->db->set("status_inv", 'Approve');
			}else{
				
				foreach ( $cek_detail as $row ) 
				{
					if($row->type=='box' || $row->type=='sheet' )
					{
						// input stok berjalan HUB
						$cek_po = $this->db->query("SELECT * FROM trs_po a 
						join trs_po_detail b on a.kode_po=b.kode_po 
						join m_produk c on b.id_produk=c.id_produk
						where b.kode_po in ('$row->no_po') and b.id_produk='$row->id_produk_simcorr'")->row();
						
						// delete jurnal pendapatan
						del_jurnal( $no_inv );

						$del_stok    = $this->db->query("DELETE FROM trs_stok_bahanbaku WHERE no_transaksi='$no_inv' and id_hub='$cek_po->id_hub' and id_produk='$row->id_produk_simcorr' ");
						
					}
				}
				$this->db->set("acc_admin", 'Y');
				$this->db->set("acc_owner", 'N');
				$this->db->set("status_inv", 'Open');
			}
			
			$this->db->where("no_invoice",$no_inv);
			$valid = $this->db->update("invoice_header");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "karina") 
		{
			if($acc=='N')
			{
				$this->db->set("acc_admin", 'Y');
			}else{
				$this->db->set("acc_admin", 'N');
			}
			
			$this->db->where("no_invoice",$no_inv);
			$valid = $this->db->update("invoice_header");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "bumagda") 
		{
			if($acc=='N')
			{
				foreach ( $cek_detail as $row ) 
				{
					if($row->type=='box' || $row->type=='sheet' )
					{
						// input stok berjalan HUB
						$cek_po = $this->db->query("SELECT * FROM trs_po a 
						join trs_po_detail b on a.kode_po=b.kode_po 
						join m_produk c on b.id_produk=c.id_produk
						where b.kode_po in ('$row->no_po') and b.id_produk='$row->id_produk_simcorr'")->row();

						// pendapatan tanpa di kurangi retur
						$pendapatan       = ($row->harga*$row->qty);
						$pajak_pendapatan = ($row->harga*$row->qty)*0.5/100;
						
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.03','Pendapatan', $pendapatan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'4.01','Pendapatan', 0,$pendapatan);
						// pajak pendapatan
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'6.37','Pajak Pendapatan', $pajak_pendapatan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'2.01.04','Pajak Pendapatan', 0,$pajak_pendapatan);
						
						
						// pembelian bahan baku		
						$harga_bahan        = 2300;
						$ton_tanpa_retur    = ($row->hasil * $cek_po->berat_bersih);
						$bhn_bk_tanpa_retur = ($ton_tanpa_retur / 0.7);
						$nominal_bahan      = $bhn_bk_tanpa_retur*$harga_bahan;

						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Penggunaan Bahan Baku',$nominal_bahan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.06','Penggunaan Bahan Baku',0, $nominal_bahan);

						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'5.01','Pembelian Bahan Baku', $nominal_bahan, 0);
						add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Pembelian Bahan Baku', 0,$nominal_bahan);

						if($row->retur_qty > 0)
						{
							// // retur pendapatan
							// $retur            = ($row->harga*$row->retur_qty);
							// $pajak_retur      = ($row->harga*$row->retur_qty)*0.5/100;
							
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'4.03','Retur Pendapatan', $retur, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.03','Retur Pendapatan', 0,$retur);
							// // pajak retur
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'2.01.04','Pajak Retur Pendapatan', $pajak_retur, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'6.37','Pajak Retur Pendapatan', 0,$pajak_retur);

							// // retur
							// $nominal_retur_bahan = ($row->retur_qty*$harga_bahan);

							// // retur jadi bahan baku
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'5.01','Retur Bahan Baku', $nominal_retur_bahan, 0);
							// add_jurnal($row->id_hub,$row->tgl_invoice, $no_inv,'1.01.05','Retur Bahan Baku', 0,$nominal_retur_bahan);
						}
						
						// stok bahan setelah di kurangi retur
						$ton            = ($row->hasil * $cek_po->berat_bersih);
						$bhn_bk         = ($ton / 0.7);

						stok_bahanbaku($no_inv, $cek_po->id_hub, $row->tgl_invoice, 'HUB', 0, $bhn_bk, 'KELUAR DENGAN INV', 'KELUAR', $row->id_produk_simcorr);
						
					}
				}

				$this->db->set("acc_owner", 'Y');
				$this->db->set("status_inv", 'Approve');
			}else{

				foreach ( $cek_detail as $row ) 
				{
					if($row->type=='box' || $row->type=='sheet' )
					{
						// input stok berjalan HUB
						$cek_po = $this->db->query("SELECT * FROM trs_po a 
						join trs_po_detail b on a.kode_po=b.kode_po 
						join m_produk c on b.id_produk=c.id_produk
						where b.kode_po in ('$row->no_po') and b.id_produk='$row->id_produk_simcorr'")->row();
						
						// delete jurnal
						del_jurnal( $no_inv );

						$del_stok    = $this->db->query("DELETE FROM trs_stok_bahanbaku WHERE no_transaksi='$no_inv' and id_hub='$cek_po->id_hub' and id_produk='$row->id_produk_simcorr' ");
						
					}
				}
				
				$this->db->set("acc_owner", 'N');
				$this->db->set("status_inv", 'Open');
			}
			
			$this->db->where("no_invoice",$no_inv);
			$valid = $this->db->update("invoice_header");

		} else {
			
			$valid = false;

		}

		return $valid;
	}
	
	function verif_byr_inv()
	{
		$id   = $this->input->post('id');
		$acc  = $this->input->post('acc');
		$app  = "";
		
		$cek_detail   = $this->db->query(" SELECT *,a.id_bayar_inv as id_ok,a.acc_owner 
		FROM trs_bayar_inv a 
		join invoice_header b on a.no_inv=b.no_invoice 
		where id_bayar_inv='$id' 
		ORDER BY id_bayar_inv")->result();

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{
			if($acc=='N')
			{				
				foreach ( $cek_detail as $row ) 
				{
					// input stok berjalan HUB
					$cek_po = $this->db->query("SELECT *, (select id_hub from trs_po b where a.no_po=b.kode_po)id_hub from invoice_detail a where no_invoice='$row->no_inv'")->row();

					// pendapatan tanpa di kurangi retur						
					add_jurnal($cek_po->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv,'1.01.02','Pembayaran Penjualan', $row->jumlah_bayar, 0);
					add_jurnal($cek_po->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv,'1.01.03','Pembayaran Penjualan', 0,$row->jumlah_bayar);
				}
				$this->db->set("acc_owner", 'Y');
			}else{
				
				foreach ( $cek_detail as $row ) 
				{
						// delete jurnal pendapatan
						del_jurnal( $id.'_'.$row->no_inv );
						
				}
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("id_bayar_inv",$id);
			$valid = $this->db->update("trs_bayar_inv");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "karina") 
		{
			
		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "bumagda") 
		{
			if($acc=='N')
			{
				foreach ( $cek_detail as $row ) 
				{
					// input stok berjalan HUB
					$cek_po = $this->db->query("SELECT *, (select id_hub from trs_po b where a.no_po=b.kode_po)id_hub from invoice_detail a where no_invoice='$row->no_inv'")->row();

					// pendapatan tanpa di kurangi retur						
					add_jurnal($cek_po->id_hub,$row->tgl_bayar, $row->no_inv,'1.01.02','Pembayaran Penjualan', $row->jumlah_bayar, 0);
					add_jurnal($cek_po->id_hub,$row->tgl_bayar, $row->no_inv,'1.01.03','Pembayaran Penjualan', 0,$row->jumlah_bayar);
				}

				$this->db->set("acc_owner", 'Y');
			}else{

				foreach ( $cek_detail as $row ) 
				{
					
					// delete jurnal pendapatan
					del_jurnal( $id.'_'.$row->no_inv );
				}
				
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("id_bayar_inv",$id);
			$valid = $this->db->update("trs_bayar_inv");

		} else {
			
			$valid = false;

		}

		return $valid;
	}	
	
	function verif_byr_inv_beli()
	{
		
		$id   = $this->input->post('id');
		$acc  = $this->input->post('acc');
		$app  = "";
		
		$cek_detail   = $this->db->query(" SELECT *,IFNULL(
			(select sum(jumlah_bayar) from trs_bayar_inv_beli t
						where t.no_inv_beli=a.no_inv_beli
						group by no_inv_beli),0) jum_bayar,
						
						a.id_bayar_inv as id_ok,a.acc_owner 
				FROM trs_bayar_inv_beli a 
				join invoice_header_beli b on a.no_inv_beli=b.no_inv_beli 
				join m_hub c on b.id_hub=c.id_hub
				join m_supp d on b.id_supp=d.id_supp
				where id_bayar_inv='$id'
				ORDER BY id_bayar_inv")->result();

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{
			if($acc=='N')
			{				
				foreach ( $cek_detail as $row ) 
				{
						// pendapatan tanpa di kurangi
						add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'5.04','Pembayaran Maklon', $row->jumlah_bayar, 0);
						add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.01','Pembayaran Maklon', 0,$row->jumlah_bayar);
						add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'6.37','Pembayaran Maklon', $row->jumlah_bayar, 0);
						add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.03','Pembayaran Maklon', 0,$row->jumlah_bayar);
				}
				$this->db->set("acc_owner", 'Y');
			}else{
				
				foreach ( $cek_detail as $row ) 
				{
						// delete jurnal pendapatan
						del_jurnal( $id.'_'.$row->no_inv_beli );
						
				}
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("id_bayar_inv",$id);
			$valid = $this->db->update("trs_bayar_inv_beli");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "karina") 
		{
			
		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "bumagda") 
		{
			if($acc=='N')
			{
				foreach ( $cek_detail as $row ) 
				{
					add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'5.04','Pembayaran Maklon', $row->jumlah_bayar, 0);
					add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.01','Pembayaran Maklon', 0,$row->jumlah_bayar);
					add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'6.37','Pembayaran Maklon', $row->jumlah_bayar, 0);
					add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.03','Pembayaran Maklon', 0,$row->jumlah_bayar);
				}

				$this->db->set("acc_owner", 'Y');
			}else{

				foreach ( $cek_detail as $row ) 
				{
					
					// delete jurnal pendapatan
					del_jurnal( $id.'_'.$row->no_inv_beli );
				}
				
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("id_bayar_inv",$id);
			$valid = $this->db->update("trs_bayar_inv_beli");

		} else {
			
			$valid = false;

		}

		return $valid;
	
	}	
	
	function verif_byr_bb()
	{
		
		$id   = $this->input->post('id');
		$acc  = $this->input->post('acc');
		$app  = "";
		
		$cek_detail   = $this->db->query(" SELECT*from trs_bayar_bb a JOIN m_hub b on a.attn=b.id_hub where id_bayar_bb='$id' order by id_bayar_bb")->result();

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{
			if($acc=='N')
			{				
				foreach ( $cek_detail as $row ) 
				{
						// pendapatan tanpa di kurangi
						// add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'5.04','Pembayaran Maklon', $row->jumlah_bayar, 0);
						// add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.01','Pembayaran Maklon', 0,$row->jumlah_bayar);
						// add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'6.37','Pembayaran Maklon', $row->jumlah_bayar, 0);
						// add_jurnal($row->id_hub,$row->tgl_bayar, $id.'_'.$row->no_inv_beli,'2.01.03','Pembayaran Maklon', 0,$row->jumlah_bayar);
				}
				$this->db->set("acc_owner", 'Y');
			}else{
				
				foreach ( $cek_detail as $row ) 
				{
						// delete jurnal pendapatan
						// del_jurnal( $id.'_'.$row->no_inv_beli );
						
				}
				$this->db->set("acc_owner", 'N');
			}
			
			$this->db->where("id_bayar_bb",$id);
			$valid = $this->db->update("trs_bayar_bb");

		}  else {
			
			$valid = false;

		}

		return $valid;
	
	}	

	function batal_inv()
	{
		$id       = $this->input->post('id');
		$app      = "";

		// KHUSUS ADMIN //
		if ($this->session->userdata('level') == "Admin") 
		{

			$this->db->set("acc_admin", 'N');
			$this->db->set("acc_owner", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		} else if ($this->session->userdata('level') == "Keuangan1" && $this->session->userdata('username') == "karina") 
		{
			$this->db->set("acc_admin", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		} else {
	
			$this->db->set("acc_owner", 'N');
			$this->db->where("no_invoice",$id);
			$valid = $this->db->update("invoice_header");

		}

		return $valid;
	}

	function save_stok_bb()
	{
		$sts_input    = $this->input->post('sts_input');
		$thn          = date('Y');

		if($sts_input=='edit')
		{
			$no_stokbb   = $this->input->post('no_stok');
			$rowloop     = $this->input->post('bucket');

			$del_detail  = $this->db->query("DELETE FROM trs_d_stok_bb WHERE no_stok='$no_stokbb' ");

			// delete jurnal & invoice
			$cek_inv = $this->db->query("SELECT*from invoice_bhn where no_stok='$no_stokbb' and no_inv_bhn in (select no_transaksi from jurnal_d)");
			if($cek_inv->num_rows() >0 )
			{
				foreach ($cek_inv->result() as $row_cek)
				{
					del_jurnal( $row_cek->no_inv_bhn );	

					$result = $this->m_master->query("DELETE FROM invoice_bhn WHERE no_stok = '$no_stokbb' and no_inv_bhn='$row_cek->no_inv_bhn' ");
				}
				
			}else{
				$result = $this->m_master->query("DELETE FROM invoice_bhn WHERE no_stok = '$no_stokbb' ");
			}

			if($del_detail)
			{
				for($loop = 0; $loop <= $rowloop; $loop++)
				{
					$no_po_bhn = $this->input->post('no_po['.$loop.']');

					$cek_harga = $this->db->query("SELECT*FROM trs_po_bhnbk where no_po_bhn in ('$no_po_bhn') limit 1")->row();

					// pecah stok
					$data_detail = array(				
						'no_stok'       => $no_stokbb,
						'id_hub'        => $this->input->post('id_hub['.$loop.']'),
						'id_po_bhn'     => $this->input->post('id_po_bhn['.$loop.']'),
						'no_po_bhn'     => $no_po_bhn,
						'tonase_po'     => str_replace('.','',$this->input->post('ton['.$loop.']')),
						'datang_bhn_bk' => str_replace('.','',$this->input->post('datang['.$loop.']')),
					);
					$result_detail = $this->db->insert('trs_d_stok_bb', $data_detail);


					$id_hub_       = $this->input->post('id_hub['.$loop.']');
					$del_detail    = $this->db->query("DELETE FROM trs_stok_bahanbaku WHERE no_transaksi='$no_stokbb' and id_hub='$id_hub_' ");

					stok_bahanbaku($no_stokbb, $this->input->post('id_hub['.$loop.']'), $this->input->post('tgl_stok'), 'HUB', str_replace('.','',$this->input->post('datang['.$loop.']')), 0, 'MASUK DENGAN PO', 'MASUK');

					
				}

			}			

			$tonase_ppi = str_replace('.','',$this->input->post('tonase_ppi')) ;

			if($result_detail)
			{
				$data_header = array(
					'no_stok'         => $no_stokbb,
					'tgl_stok'        => $this->input->post('tgl_stok'),
					'id_timbangan'    => $this->input->post('id_timb'),
					'no_timbangan'    => $this->input->post('no_timb'),
					'total_timb'      => str_replace('.','',$this->input->post('jum_timb')),
					'muatan_ppi'      => str_replace('.','',$this->input->post('muat_ppi')),
					'tonase_ppi'      => $tonase_ppi,
					'total_item'      => str_replace('.','',$this->input->post('total_bb_item')),
					'sisa_stok'      => str_replace('.','',$this->input->post('sisa_timb')),

				);
			
				$this->db->where('id_stok', $this->input->post('id_stok_h'));
				$result_header = $this->db->update('trs_h_stok_bb', $data_header);

				if($result_header)
				{
					// input invoice bahan
					inv_bahan($no_stokbb,'edit',$cek_harga->hrg_bhn); 
				}
					// input stok berjalan PPI
				if($tonase_ppi>0)
				{
					$data_stok_berjalan = array(				
						'no_transaksi'    => $no_stokbb,
						'id_hub'          => null,
						'tgl_input'       => $this->input->post('tgl_stok'),
						'jam_input'       => date("H:i:s"),
						'jenis'           => 'PPI',
						'masuk'           => $tonase_ppi,
						'keluar'          => 0,
						'ket'             => 'MASUK DENGAN PO',
						'status'          => 'MASUK',
					);
					// $result_stok_berjalan = $this->db->insert('trs_stok_bahanbaku', $data_stok_berjalan);

					$this->db->where('no_transaksi', $no_stokbb);
					$this->db->where('jenis', 'PPI');
					$this->db->where('tgl_input', $this->input->post('tgl_stok'));
					$result_stok_berjalan = $this->db->update('trs_stok_bahanbaku', $data_stok_berjalan);
				
				}
			}
		}else{
			$no_stokbb   = $this->m_fungsi->urut_transaksi('STOK_BB').'/'.'STOK/'.$thn;
			$tonase_ppi  = str_replace('.','',$this->input->post('tonase_ppi')) ;
			
			$rowloop     = $this->input->post('bucket');
			for($loop = 0; $loop <= $rowloop; $loop++)
			{
				$no_po_bhn = $this->input->post('no_po['.$loop.']');

				$cek_harga = $this->db->query("SELECT*FROM trs_po_bhnbk where no_po_bhn in ('$no_po_bhn') limit 1")->row();

				$data_detail = array(				
					'no_stok'       => $no_stokbb,
					'id_hub'        => $this->input->post('id_hub['.$loop.']'),
					'id_po_bhn'     => $this->input->post('id_po_bhn['.$loop.']'),
					'no_po_bhn'     => $no_po_bhn,
					'tonase_po'     => str_replace('.','',$this->input->post('ton['.$loop.']')),
					'datang_bhn_bk' => str_replace('.','',$this->input->post('datang['.$loop.']')),
				);
				$result_detail = $this->db->insert('trs_d_stok_bb', $data_detail);

				// input stok berjalan

				stok_bahanbaku($no_stokbb, $this->input->post('id_hub['.$loop.']'), $this->input->post('tgl_stok'), 'HUB', str_replace('.','',$this->input->post('datang['.$loop.']')), 0, 'MASUK DENGAN PO', 'MASUK');

				
			}

			if($result_detail)
			{
				$data_header = array(
					'no_stok'         => $no_stokbb,
					'tgl_stok'        => $this->input->post('tgl_stok'),
					'id_timbangan'    => $this->input->post('id_timb'),
					'no_timbangan'    => $this->input->post('no_timb'),
					'total_timb'      => str_replace('.','',$this->input->post('jum_timb')),
					'muatan_ppi'      => str_replace('.','',$this->input->post('muat_ppi')),
					'tonase_ppi'      => str_replace('.','',$this->input->post('tonase_ppi')),
					'total_item'      => str_replace('.','',$this->input->post('total_bb_item')),
					'sisa_stok'      => str_replace('.','',$this->input->post('sisa_timb')),

				);
			
				$result_header = $this->db->insert('trs_h_stok_bb', $data_header);

				if($result_header)
				{
					// input invoice bahan
					inv_bahan($no_stokbb,'add',$cek_harga->hrg_bhn);
					// echo $cek_harga->hrg_bhn;
				}
			}

			// input stok berjalan PPI
			if($tonase_ppi>0)
			{
				stok_bahanbaku($no_stokbb, NULL, $this->input->post('tgl_stok'), 'PPI', $tonase_ppi, 0, 'MASUK DENGAN PO', 'MASUK');
			
			}
				
		}
		
		return $result_header;
			
	}

	function inv_stok_bb($no_stokbb)
	{
		$queryd   = $this->db->query("SELECT * FROM trs_d_stok_bb where no_stok='$no_stokbb' ");
		foreach($queryd->result() as $r)
		{			
			$cek_harga = $this->db->query("SELECT*FROM trs_po_bhnbk where no_po_bhn in ('$r->no_po_bhn')")->row();
				
			// input invoice bahan
			inv_bahan($no_stokbb,'edit',$cek_harga->hrg_bhn); 
			
		}
	}

	function save_stok_ppi()
	{
		$sts_input    = $this->input->post('sts_input');
		$thn          = date('Y');

		if($sts_input=='edit')
		{
			$no_stok_ppi   = $this->input->post('no_stok_ppi');
			$id_stok_ppi   = $this->input->post('id_stok_ppi');
			$jam_stok      = $this->input->post('jam_stok');
			// delete stok sebelumnya
			$del_detail    = $this->db->query("DELETE FROM trs_stok_ppi WHERE no_stok_ppi='$no_stok_ppi' ");

		}else{
			$no_stok_ppi   = $this->m_fungsi->urut_transaksi('STOK_BB_PPI').'/'.'STOK_PPI/'.$thn;			
			$jam_stok      = date('H:i:s');

		}

		for($loop = 1; $loop <= 8; $loop++)
		{
			$data_detail = array(				
				'no_stok_ppi'   => $no_stok_ppi,
				'tgl_stok'      => $this->input->post('tgl_stok'),
				'ket_header'    => $this->input->post('ket_header'),
				'jam_stok'      => $jam_stok,
				'ket'           => $this->input->post('ket'.$loop),
				'tonase_masuk'  => str_replace('.','',$this->input->post('masuk'.$loop)),
				'tonase_keluar' => str_replace('.','',$this->input->post('keluar'.$loop)),
				'status' 		=> 'Open',
			);
			$result_detail = $this->db->insert('trs_stok_ppi', $data_detail);

			// input stok berjalan PPI

			// stok_bahanbaku($no_stokbb, NULL, $this->input->post('tgl_stok'), 'PPI', $tonase_ppi, 0, 'MASUK DENGAN PO', 'MASUK');
		}
		
		return $result_detail;
			
	}

	function changeKetFile()
	{
		$no_inv = $_POST["no_inv"];
		$stat = $_POST["status_modal"];
		$ket_file = $_POST["ket_file"];

		$this->db->set("ket_".$stat, $ket_file);
		$this->db->where("no_invoice", $no_inv);
		$data = $this->db->update("invoice_header");
		$msg = "BERHASIL TAMBAH KETERANGAN ".strtoupper($stat).'!';

		return array(
			'data' => $data,
			'msg' => $msg,
		);
	}

	function cekInv()
	{
		$opsi = $_POST["opsi"];
		if($opsi == 'sj_inv'){
			$stat = $opsi;
			$no_inv = $_POST["oNoInv"];
		}else{
			$stat = $_POST["status_modal"];
			$no_inv = $_POST["no_inv"];
		}

		$this->db->set("cek_".$stat, date('Y-m-d H:i:s'));
		$this->db->where("no_invoice", $no_inv);
		$data = $this->db->update("invoice_header");
		$msg = "BERHASIL CEK ".strtoupper($stat).'!';

		return array(
			'data' => $data,
			'msg' => $msg,
		);
	}

	function sHpsFile()
	{
		$hps_file_inv = $_POST["hps_file_inv"];
		$id_inv = $_POST["id_inv"];
		$no_faktur = $_POST["no_faktur"];
		$tgl_blk = $_POST["tgl_blk"];
		$tgl_invd = $_POST["tgl_invd"];
		$ket = $_POST["ket"];
		if($hps_file_inv == 'DDDDD' && ($tgl_blk != '' || $tgl_invd != '' || $no_faktur != '')){
			if($ket == 'faktur'){
				$this->db->set("no_faktur", $no_faktur);
			}
			if($ket == 'inv_terima'){
				$this->db->set("inp_inv_terima", $tgl_invd.' '.date('H:i:s'));
			}
			if($ket == 'sj_balik'){
				$this->db->set("tgl_sj_blk", $tgl_blk);
			}
			$this->db->where("id", $id_inv);
			$data = $this->db->update("invoice_header");
			$msg = "BERHASIL UPDATE ".strtoupper($ket).'!';
		}else if($hps_file_inv == 'HAPUS'){
			// Hapus File Foto
			$cek_data = $this->db->query("SELECT * FROM invoice_header where id='$id_inv'")->row();
			if($ket == 'bc' && $cek_data->img_bc != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_bc/".$cek_data->img_bc);
			}else if($ket == 'faktur' && $cek_data->img_faktur != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_faktur/".$cek_data->img_faktur);
			}else if($ket == 'resi' && $cek_data->img_resi != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_resi/".$cek_data->img_resi);
			}else if($ket == 'inv_terima' && $cek_data->img_inv_terima != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_inv_terima/".$cek_data->img_inv_terima);
			}else if($ket == 'mutasi' && $cek_data->img_mutasi != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_mutasi/".$cek_data->img_mutasi);
			}else if($ket == 'sj_balik' && $cek_data->img_sj_balik != 'foto.jpg'){
				$uLink = unlink("assets/gambar_inv_sj_balik/".$cek_data->img_sj_balik);
			}else{
				$uLink = true;
			}
			if($uLink){
				if($ket == 'faktur'){
					$this->db->set("no_faktur", null);
				}
				if($ket == 'sj_balik'){
					$this->db->set("tgl_sj_blk", null);
				}
				$this->db->set("img_".$ket, null);
				$this->db->set("inp_".$ket, null);
				$this->db->set("cek_".$ket, null);
				$this->db->where("id", $id_inv);
				$data = $this->db->update("invoice_header");
			}
			$msg = "BERHASIL HAPUS ".strtoupper($ket).'!';
		}else{
			$msg = "COBA LAGI ".strtoupper($ket).'!';
		}
		
		return array(
			'data' => $data,
			'msg' => $msg,
		);
	}

	function updateInvMutasi()
	{
		$qInv = $this->db->query("SELECT*FROM invoice_header WHERE acc_owner='N' GROUP BY no_invoice");
		if($qInv->num_rows() != 0){
			foreach($qInv->result() as $header){
				if($header->type== 'roll') {
					// ROLL
					$sqlLabel = $this->db->query("SELECT*FROM invoice_detail WHERE no_invoice='$header->no_invoice' GROUP BY nm_ker DESC,g_label ASC,no_po");
					// TAMPILKAN DULU LABEL
					$totalHarga = 0;
					foreach($sqlLabel->result() as $label){
						// TAMPILKAN ITEMNYA
						$weightNmLbPo = 0;
						$sqlWidth = $this->db->query("SELECT*FROM invoice_detail
						WHERE no_invoice='$label->no_invoice' AND nm_ker='$label->nm_ker' AND g_label='$label->g_label' AND no_po='$label->no_po'
						ORDER BY width ASC");
						foreach($sqlWidth->result() as $items){
							// BERAT SESETAN
							$fixBerat = $items->weight - $items->seset;
							// TOTAL BERAT PER GSM - LABEL - PO
							$weightNmLbPo += $fixBerat;
						}
						// CARI HARGANYA
						$sqlHargaPo = $this->db->query("SELECT*FROM invoice_detail
						WHERE no_invoice='$label->no_invoice' AND nm_ker='$label->nm_ker' AND g_label='$label->g_label' AND no_po='$label->no_po'")->row();
						// PERKALIAN ANTARA TOTAL BERAT DAN HARGA PO
						$weightXPo = round($weightNmLbPo * $sqlHargaPo->harga);
						$totalHarga += $weightXPo;
					}
				}else{
					// BOX
					$sqlLabel = $this->db->query("SELECT*FROM invoice_detail WHERE no_invoice='$header->no_invoice' GROUP BY nm_ker DESC,g_label ASC,no_po");
					$totalHarga = 0;
					foreach($sqlLabel->result() as $label){
						$total_harga = round(($label->qty - $label->retur_qty) * $label->harga);
						$totalHarga += $total_harga;
					}
				}

				// RUMUS
				// JIKA ADA DISCOUNT
				if($header->disc != 0){
					$subTotal = $totalHarga - ($totalHarga * ($header->disc/100));
				}else{
					$subTotal = $totalHarga;
				}
				if($header->pajak == 'ppn'){
					// PPN 10 %
					if($header->inc_exc=='Include'){
						$terbilang = round($subTotal);
					}else if($header->inc_exc=='Exclude'){
						$terbilang = round($subTotal + (0.11 * $subTotal));
					}else{
						$terbilang = '';
					}
				}else if($header->pajak == 'ppn_pph'){
					// PPH22
					if($header->inc_exc=='Include'){
						$terbilang = round($subTotal + (0.001 * $subTotal));
					}else if($header->inc_exc=='Exclude'){
						$terbilang = round($subTotal + (0.11 * $subTotal) + (0.001 * $subTotal));
					}else{
						$terbilang = '';
					}
				}else{
					// NON
					$terbilang = $subTotal;
				}

				// UPDATE
				$this->db->set('jml_mutasi', $terbilang);
				$this->db->where('no_invoice', $header->no_invoice);
				$data = $this->db->update('invoice_header');
			}
		}else{
			$data = true;
		}

		return array(
			'data' => $data,
		);
	}

	function updateExpired()
	{
		// CEK MUTASI TAPI MASIH BELUM LUNAS
		$qInvBayarBlmLunas = $this->db->query("SELECT h.* FROM invoice_header h
		LEFT JOIN invoice_bayar p ON h.no_invoice=p.no_invoice
		WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.acc_owner!='Y' AND h.img_inv_terima IS NOT NULL AND h.img_mutasi IS NOT NULL
		AND (DATEDIFF(h.tgl_jatuh_tempo, h.tgl_invoice) + DATEDIFF(SUBSTRING(h.inp_inv_terima, 1, 10), CURDATE())) < '0' AND (h.jml_mutasi - p.jumlah) >= '0'
		GROUP BY h.no_invoice");
		if($qInvBayarBlmLunas->num_rows() > 0){
			foreach($qInvBayarBlmLunas->result() as $xbyx){
				$this->db->set("status_inv", 'Xp');
				$this->db->set("cek_global", date('Y-m-d H:i:s'));
				$this->db->where("id", $xbyx->id);
				$xByrInv = $this->db->update("invoice_header");
			}
		}else{
			$xByrInv = true;
		}

		// CEK MUTASI
		if($xByrInv){
			$qInvoice = $this->db->query("SELECT h.*, DATEDIFF(h.tgl_jatuh_tempo, h.tgl_invoice) AS tempo, DATEDIFF(SUBSTRING(h.inp_inv_terima, 1, 10), CURDATE()) AS tempo_invd FROM invoice_header h
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.img_inv_terima IS NOT NULL AND h.img_mutasi IS NULL
			GROUP BY h.no_invoice");
			if($qInvoice->num_rows() > 0){
				foreach($qInvoice->result() as $invoice){
					$sisa = $invoice->tempo + $invoice->tempo_invd;
					if($sisa < 0){
						$this->db->set("status_inv", 'Xp');
						$this->db->set("cek_global", date('Y-m-d H:i:s'));
						$this->db->where("id", $invoice->id);
						$xMutasi = $this->db->update("invoice_header");
					}else{
						$xMutasi = true;
					}
				}
			}else{
				$xMutasi = true;
			}
		}


		// CEK SURAT JALAN BALIK
		if($xMutasi){
			$qSJBalik = $this->db->query("SELECT*FROM invoice_header h
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.img_sj_balik IS NULL AND DATEDIFF(h.tgl_invoice, CURDATE()) <= '-6'
			GROUP BY h.no_invoice");
			if($qSJBalik->num_rows() > 0){
				foreach($qSJBalik->result() as $sjblk){
					$this->db->set("status_inv", 'Xp');
					$this->db->set("cek_global", date('Y-m-d H:i:s'));
					$this->db->where("id", $sjblk->id);
					$xSJBalik = $this->db->update("invoice_header");
				}
			}else{
				$xSJBalik = true;
			}
		}

		// CEK INVOICE DITERIMA
		if($xSJBalik){
			$qInvDiterima = $this->db->query("SELECT*FROM invoice_header h
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.img_resi IS NOT NULL AND h.img_inv_terima IS NULL AND DATEDIFF(SUBSTRING(h.inp_resi, 1, 10), CURDATE()) <= '-3'
			GROUP BY h.no_invoice");
			if($qInvDiterima->num_rows() > 0){
				foreach($qInvDiterima->result() as $invterima){
					$this->db->set("status_inv", 'Xp');
					$this->db->set("cek_global", date('Y-m-d H:i:s'));
					$this->db->where("id", $invterima->id);
					$xInvDiterima = $this->db->update("invoice_header");
				}
			}else{
				$xInvDiterima = true;
			}
		}

		// CEK NO RESI
		if($xInvDiterima){
			$qNoResi = $this->db->query("SELECT*FROM invoice_header h
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.img_sj_balik IS NOT NULL AND h.img_resi IS NULL
			AND DATEDIFF(IF(h.tgl_sj_blk IS NULL, SUBSTRING(h.inp_sj_balik, 1, 10), h.tgl_sj_blk), CURDATE()) <= '-4'
			GROUP BY h.no_invoice");
			if($qNoResi->num_rows() > 0){
				foreach($qNoResi->result() as $noresi){
					$this->db->set("status_inv", 'Xp');
					$this->db->set("cek_global", date('Y-m-d H:i:s'));
					$this->db->where("id", $noresi->id);
					$xNoResi = $this->db->update("invoice_header");
				}
			}else{
				$xNoResi = true;
			}
		}

		// CEK FAKTUR
		if($xNoResi){
			$qFaktur = $this->db->query("SELECT*FROM invoice_header h
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.pajak!='nonppn' AND h.img_sj_balik IS NOT NULL AND h.img_faktur IS NULL
			AND DATEDIFF(IF(h.tgl_sj_blk IS NULL, SUBSTRING(h.inp_sj_balik, 1, 10), h.tgl_sj_blk), CURDATE()) <= '-3'
			GROUP BY h.no_invoice");
			if($qFaktur->num_rows() > 0){
				foreach($qFaktur->result() as $faktur){
					$this->db->set("status_inv", 'Xp');
					$this->db->set("cek_global", date('Y-m-d H:i:s'));
					$this->db->where("id", $faktur->id);
					$xFaktur = $this->db->update("invoice_header");
				}
			}else{
				$xFaktur = true;
			}
		}

		// CEK YANG ADA BC
		if($xFaktur){
			$qBC = $this->db->query("SELECT h.* FROM invoice_header h
			INNER JOIN m_pelanggan p ON h.id_perusahaan=p.id_pelanggan
			WHERE h.tgl_invoice BETWEEN '2025-07-01' AND '9999-01-01' AND h.status_inv!='Xp' AND h.type!='roll' AND p.bc='Y' AND h.pajak!='nonppn' AND h.img_sj_balik IS NOT NULL AND h.img_bc IS NULL
			AND DATEDIFF(IF(h.tgl_sj_blk IS NULL, SUBSTRING(h.inp_sj_balik, 1, 10), h.tgl_sj_blk), CURDATE()) <= '-4'
			GROUP BY h.no_invoice");
			if($qBC->num_rows() > 0){
				foreach($qBC->result() as $bc){
					$this->db->set("status_inv", 'Xp');
					$this->db->set("cek_global", date('Y-m-d H:i:s'));
					$this->db->where("id", $bc->id);
					$xBc = $this->db->update("invoice_header");
				}
			}else{
				$xBc = true;
			}
		}
		($xBc) ? $data = true : $data = true;

		return array(
			'data' => $data,
			'xSJBalik' => $xSJBalik,
			'xMutasi' => $xMutasi,
			'xInvDiterima' => $xInvDiterima,
			'xNoResi' => $xNoResi,
			'xFaktur' => $xFaktur,
			'xBc' => $xBc,
		);
	}

	function updateMutasiBayar()
	{
		$qInv = $this->db->query("SELECT*FROM invoice_header h
		WHERE h.img_mutasi IS NOT NULL AND h.jml_mutasi IS NOT NULL AND h.acc_owner='N'
		AND NOT EXISTS(SELECT*FROM invoice_bayar b WHERE h.no_invoice=b.no_invoice)
		GROUP BY h.no_invoice");
		if($qInv->num_rows() != 0 || $qInv->num_rows() != null){
			foreach($qInv->result() as $r){
				// GET SALES
				if($r->type == 'roll'){
					$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
						INNER JOIN m_perusahaan p ON h.id_perusahaan=p.id
						INNER JOIN m_sales s ON p.id_sales=s.id_sales
						WHERE h.no_invoice='$r->no_invoice'
						GROUP BY s.id_sales")->row();
				}else{
					$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
						INNER JOIN m_pelanggan p ON h.id_perusahaan=p.id_pelanggan
						INNER JOIN m_sales s ON p.id_sales=s.id_sales
						WHERE h.no_invoice='$r->no_invoice'
						GROUP BY s.id_sales")->row();
				}
				$h = [
					'type' => $r->type,
					'id_sales' => $idS->id_sales,
					'id_pelanggan' => $r->id_perusahaan,
					'no_invoice' => $r->no_invoice,
					'tgl_bayar' => $r->tgl_jatuh_tempo,
					'file_mutasi' => $r->img_mutasi,
					'jumlah' => $r->jml_mutasi,
					'ket_byr' => '',
				];
				$data = $this->db->insert("invoice_bayar", $h);
			}
		}else{
			$data = true;
		}

		return array(
			'data' => $data,
		);
	}

	function btnSakti()
	{
		$id_inv = $_POST["id_inv"];
		$jenis = $_POST["jenis"];
		$izin = $_POST["izin"];
		$jenisIzin = $_POST["jenisIzin"];
		if($jenis == 'izin'){
			($izin == 'N') ? $z = 'Y' : $z = 'N';
			$this->db->set("izin_".$jenisIzin, $z);
		}else{
			$this->db->set("status_inv", 'Open');
			$this->db->set("img_".$jenis, 'foto.jpg');
			$this->db->set("inp_".$jenis, date('Y-m-d').' 00:00:00');
			$this->db->set("cek_".$jenis, date('Y-m-d').' 00:00:00');
		}
		$this->db->where("id", $id_inv);
		$data = $this->db->update("invoice_header");
		return array(
			'data' => $data,
		);
	}

	function addPotonganInv()
	{
		$id_inv = $_POST["id_inv"];
		$no_inv = $_POST["no_inv_old"];
		$pot_id = $_POST["pot_id"];
		$pot_title = $_POST["pot_title"];
		$opsi = $_POST["opsi"];
		$pot_potongan = str_replace('.', '', $_POST["pot_potongan"]);
		$header = $this->db->query("SELECT*FROM invoice_header a WHERE a.id='$id_inv' AND a.no_invoice='$no_inv'")->row();
		$uTotal = '';

		if($pot_title == '' || $pot_potongan == ''){
			$data = false;
			$msg = 'LENGKAPI INPUTAN!';
		}else if($header->acc_owner == 'Y'){
			$data = false;
			$msg = 'INVOICE SUDAH DI ACC!';
		}else if(($pot_potongan > $header->jml_mutasi) && $opsi == 'add'){
			$data = false;
			$msg = 'POTONGAN LEBIH DARI TOTAL INVOICE!';
		}else{
			$list = [
				'pot_tipe' => $header->type,
				'no_invoice' => $no_inv,
				'pot_title' => $pot_title,
				'pot_potongan' => $pot_potongan,
				'pot_time' => date('Y-m-d H:i:s'),
			];
			if($opsi == 'add'){
				$data = $this->db->insert("invoice_header_potongan", $list);
			}else{
				$this->db->where('id', $pot_id);
				$data = $this->db->delete("invoice_header_potongan");
			}
			if($data){
				$this->db->set('cek_global', date('Y-m-d H:i:s'));
				$this->db->set('acc_owner', 'N');
				$this->db->set('status_inv', 'Open');
				$this->db->where('no_invoice', $no_inv);
				$this->db->where('id', $id_inv);
				$uHeader = $this->db->update('invoice_header');
				// update total
				if($uHeader){
					$uTotal = $this->m_fungsi->hitungInvoice($id_inv, $no_inv);
				}
			}
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'uTotal' => $uTotal,
		];
	}

	function simpanAkses()
	{
		foreach($this->cart->contents() as $r){
			$slt_pilih = $r['options']['slt_pilih'];
			$id_invoice = $r['options']['id_invoice'];
			$this->db->set($slt_pilih, 'Y');
			$this->db->where("id", $id_invoice);
			$data = $this->db->update("invoice_header");
		}

		return [
			'data' => $data,
		];
	}

	function simpanAksesTT()
	{
		$id_tt = $_POST["id_tt"];
		$jenis = $_POST["jenis"];
		$tgl = $_POST["tgl"];
		$id_pelanggan = $_POST["id_pelanggan"];
		$bank = $_POST["bank"];
		$pajak = $_POST["pajak"];
		$nm_pelanggan = $_POST["nm_pelanggan"];
		$attn = $_POST["attn"];
		$alamat = $_POST["alamat"];
		$statusInput = $_POST["statusInput"];
		
		$data = ''; $msg = '';
		if($tgl == ""){
			$data = false; $msg = 'PILIH TGL!'; $iHeader = false; $iDetail = false;
		}else if($pajak == ""){
			$data = false; $msg = 'PILIH PAJAK!'; $iHeader = false; $iDetail = false;
		}else if($bank == ""){
			$data = false; $msg = 'PILIH BANK!'; $iHeader = false; $iDetail = false;
		}else{
			$tgl2 = explode('-', $tgl);
			$bulan = $tgl2[1];
			$tahun2 = $tgl2[0];

			if($statusInput == 'insert'){
				// $cek = $this->db->query("SELECT*FROM tt_header WHERE tgl_tt LIKE '%$tahun2%' ORDER BY no_tt DESC LIMIT 1");
				$cek = $this->db->query("SELECT*FROM tt_header WHERE tgl_tt LIKE '%$tahun2%' ORDER BY id_tt DESC LIMIT 1");
				if($cek->num_rows() != 0){
					$no1 = explode('/', $cek->row()->no_tt);
					$no2 = (int)$no1[3] + 1;
				}else{
					$no2 = 1;
				}
				$noFIX = 'TT/'.$tahun2.'/'.$bulan.'/'.str_pad($no2, 4, "0", STR_PAD_LEFT);
			}
			if($statusInput == 'update'){
				$header = $this->db->query("SELECT*FROM tt_header WHERE id_tt='$id_tt'")->row();
				$noFIX = $header->no_tt;
			}

			$sumInv = 0;
			if($this->cart->total_items() != 0){
				foreach($this->cart->contents() as $r){
					$id_invoice = $r['options']['id_invoice'];
					$inv = $this->db->query("SELECT LTRIM(d.no_surat) AS no_surat,d.type AS tpp,h.* FROM invoice_header h
					INNER JOIN invoice_detail d ON h.no_invoice=d.no_invoice
					WHERE h.id='$id_invoice'
					GROUP BY h.no_invoice,LTRIM(d.no_surat),h.id_perusahaan,h.id")->row();
					$dDtl = [
						'no_tt' => $noFIX,
						'jenis_tt' => $inv->tpp,
						'tgl_invoice' => $inv->tgl_invoice,
						'tgl_jatuh_tempo' => $inv->tgl_jatuh_tempo,
						'no_faktur' => $inv->no_faktur,
						'no_invoice' => $inv->no_invoice,
						'no_surat' => $inv->no_surat,
						'nominal_inv' => ($inv->jml_mutasi == null) ? 0 : $inv->jml_mutasi,
					];
					$iDetail = $this->db->insert("tt_detail", $dDtl);
					$sumInv += ($inv->jml_mutasi == null) ? 0 : $inv->jml_mutasi;
				}
			}else{
				$iDetail = true;
			}

			if($iDetail){
				if($statusInput == 'insert'){
					$dHead = [
						'no_tt' => $noFIX,
						'tipe_tt' => $jenis,
						'tgl_tt' => $tgl,
						'id_pelanggan' => $id_pelanggan,
						'nm_pelanggan_tt' => strtoupper($nm_pelanggan),
						'attn_tt' => strtoupper($attn),
						'alamat_tt' => strtoupper($alamat),
						'total_tt' => $sumInv,
						'bank_tt' => ($bank == '') ? null : $bank,
						'pajak_tt' => $pajak,
						'add_time' => date('Y-m-d H:i:s'),
						'add_user' => $this->username,
					];
					$iHeader = $this->db->insert("tt_header", $dHead);
					$msg = "INPUT DATA OK!";
				}
				if($statusInput == 'update'){
					$totInvEdit = $sumInv + $header->total_tt;
					$this->db->set("tgl_tt", $tgl);
					$this->db->set("nm_pelanggan_tt", strtoupper($nm_pelanggan));
					$this->db->set("attn_tt", strtoupper($attn));
					$this->db->set("alamat_tt", strtoupper($alamat));
					$this->db->set("total_tt", $totInvEdit);
					$this->db->set("bank_tt", ($bank == '') ? null : $bank);
					$this->db->set("pajak_tt", $pajak);
					$this->db->where("id_tt", $id_tt);
					$iHeader = $this->db->update("tt_header");
					$msg = "EDIT DATA OK!";
				}
				$data = true;
			}
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'iHeader' => $iHeader,
			'iDetail' => $iDetail,
		];
	}

	function editNoFak()
	{
		$e_faktur = $_POST["e_faktur"];
		$id_td = $_POST["id_td"];

		if($e_faktur < 0){
			$data = false; $msg = 'INPUT SALAH!';
		}else{
			$this->db->set("no_faktur", ($e_faktur == "") ? null : $e_faktur);
			$this->db->where("id_td", $id_td);
			$data = $this->db->update("tt_detail");
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function batatEditTT()
	{
		$id_tt = $_POST["id_tt"];
		$id_td = $_POST["id_td"];

		$header = $this->db->query("SELECT*FROM tt_header WHERE id_tt='$id_tt'")->row();
		$detail = $this->db->query("SELECT*FROM tt_detail WHERE id_td='$id_td'")->row();

		// UPDATE TOTAL
		$nominal = $header->total_tt - $detail->nominal_inv;
		$this->db->set("total_tt", $nominal);
		$this->db->where("id_tt", $id_tt);
		$tHead = $this->db->update("tt_header");

		if($tHead){
			$this->db->where("id_td", $id_td);
			$data = $this->db->delete("tt_detail");
		}

		return [
			'tHead' => $tHead,
			'data' => $data,
		];
	}

	function hapusTT()
	{
		$id_tt = $_POST["id_tt"];
		$header = $this->db->query("SELECT*FROM tt_header WHERE id_tt='$id_tt'")->row();

		$this->db->where("no_tt", $header->no_tt);
		$detail = $this->db->delete("tt_detail");
		if($detail){
			$this->db->where("no_tt", $header->no_tt);
			$header = $this->db->delete("tt_header");
		}

		return [
			'header' => $header,
			'detail' => $detail,
		];
	}

	function invInputNominalMutasi()
	{
		$id = $_POST["id"];
		$opsi = $_POST["opsi"];
		$no_invoice = $_POST["no_invoice"];
		$dit_nominal = $_POST["dit_nominal"];
		$dit_tgl = $_POST["dit_tgl"];
		$dit_ket = $_POST["dit_ket"];
		$now = date('Y-m-d H:i:s');

		$header = $this->db->query("SELECT*FROM invoice_header WHERE no_invoice='$no_invoice'")->row();
		$bayar = $this->db->query("SELECT*FROM invoice_bayar WHERE no_invoice='$no_invoice'");

		if($opsi == 'cek'){
			$this->db->set("cek_mutasi", $now);
			$this->db->where("no_invoice", $no_invoice);
			$data = $this->db->update("invoice_header");
			$msg = 'OK!';
		}else{
			if($dit_nominal == "" || $dit_nominal == 0 || $dit_nominal < 0 || $dit_tgl == ""){
				$data = false;
				$msg = "LENGKAPI INPUTAN";
			}else{
				$this->db->set('inp_mutasi', date('Y-m-d H:i:s'));
				$this->db->set('cek_global', $now);
				$this->db->set('cek_mutasi', null);
				$this->db->set('acc_owner', 'N');
				$this->db->set('status_inv', 'Open');
				$this->db->where('no_invoice', $no_invoice);
				$update = $this->db->update('invoice_header');

				// GET SALES
				if($header->type == 'roll'){
					$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
						INNER JOIN m_perusahaan p ON h.id_perusahaan=p.id
						INNER JOIN m_sales s ON p.id_sales=s.id_sales
						WHERE h.no_invoice='$header->no_invoice'
						GROUP BY s.id_sales")->row();
				}else{
					$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
						INNER JOIN m_pelanggan p ON h.id_perusahaan=p.id_pelanggan
						INNER JOIN m_sales s ON p.id_sales=s.id_sales
						WHERE h.no_invoice='$header->no_invoice'
						GROUP BY s.id_sales")->row();
				}

				if($update && $bayar->num_rows() == 0){
					$h = [
						'type' => $header->type,
						'id_sales' => $idS->id_sales,
						'id_pelanggan' => $header->id_perusahaan,
						'no_invoice' => $no_invoice,
						'tgl_bayar' => $dit_tgl,
						'file_mutasi' => $header->img_mutasi,
						'jumlah' => $dit_nominal,
						'ket_byr' => $dit_ket,
					];
					$data = $this->db->insert("invoice_bayar", $h);
				}else{
					if($update){
						$this->db->set("type", $header->type);
						$this->db->set("id_sales", $idS->id_sales);
						$this->db->set("id_pelanggan", $header->id_perusahaan);
						$this->db->set("tgl_bayar", $dit_tgl);
						$this->db->set("jumlah", $dit_nominal);
						$this->db->set("ket_byr", $dit_ket);
						// $this->db->set("cek_byr", null);
						$this->db->where("id", $id);
						$this->db->where("no_invoice", $no_invoice);
						$data = $this->db->update("invoice_bayar");
					}
				}
				$msg = 'OK!';
			}
		}

		return array(
			'data' => $data,
			'msg' => $msg,
		);
	}

	function hpsInvMutasi()
	{
		$id = $_POST["id"];
		$no_invoice = $_POST["no_invoice"];
		$header = $this->db->query("SELECT * FROM invoice_header WHERE no_invoice='$no_invoice'")->row();
		$idBayar = $this->db->query("SELECT*FROM invoice_bayar WHERE id='$id'")->row();
		$bayar = $this->db->query("SELECT*FROM invoice_bayar WHERE no_invoice='$no_invoice'");

		// HAPUS MUTASI HEADER
		if($bayar->num_rows() == 1){
			unlink("assets/gambar_inv_mutasi/".$header->img_mutasi);
			$this->db->set('img_mutasi', null);
			$this->db->set('inp_mutasi', null);
		}
		$this->db->set('cek_mutasi', null);
		$this->db->set('acc_owner', 'N');
		$this->db->set('status_inv', 'Open');
		$this->db->where('no_invoice', $no_invoice);
		$update = $this->db->update('invoice_header');

		if($update){
			// HAPUS IMG JIKA LEBIH DARI SATU PEMBAYARAN
			if($bayar->num_rows() != 1){
				unlink("assets/gambar_inv_mutasi/".$idBayar->file_mutasi);
			}
			if($id != 0){
				$this->db->where("id", $id);
			}
			$this->db->where("no_invoice", $no_invoice);
			$data = $this->db->delete("invoice_bayar");
		}

		return array(
			'data' => $data,
		);
	}

	function generateFileName()
	{
		$stringSpace = '0123456789_abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$stringLength = strlen($stringSpace);
		$string = str_repeat($stringSpace, ceil(11 / $stringLength));
		$shuffledString = str_shuffle($string);
		$code = substr($shuffledString, 1, 11);
		return $code;
	}

	function uploadInvLamSJBalik()
	{
		$id_header = $this->input->post('blk_id');

		// FILE
		$config['upload_path'] = './assets/lam_inv_sj_balik/';
		$config['allowed_types'] = 'jpg|jpeg|png|pdf';
		$config['max_size'] = 2048; // 2MB
		$config['overwrite'] = true;
		$thn = substr(date('Y'), 2, 2); $bln = date('m'); $date = date('d');
		$config['file_name'] = $thn.$bln.$date.'-'.$this->generateFileName();
		$this->load->library('upload',$config);
		$this->upload->initialize($config);

		if(!$this->upload->do_upload('blk_foto')) {
			$file = false; $msg = 'UKURAN / FORMAT FILE TIDAK DIDUKUNG!';
		}else{
			if($this->upload->do_upload('blk_foto')){
				$gbrBukti = $this->upload->data();
				$filefoto = $gbrBukti['file_name'];

				$this->db->set('img_sj_balik', $filefoto);
				$this->db->set('inp_sj_balik', date('Y-m-d H:i:s'));
				$this->db->where('id', $id_header);
				$file = $this->db->update('invoice_laminasi_header');
				$msg = 'BERHASIL UPLOAD!';
			}
		}

		return [
			'id_header' => $id_header,
			'file' => $file,
			'msg' => $msg,
		];
	}

	function uploadMutasi()
	{
		$mut_noinv = $this->input->post('mut_noinv');
		$mut_tgl = $this->input->post('mut_tgl');
		$mut_nominal = str_replace('.', '', $this->input->post('mut_nominal'));
		$mut_ket = $this->input->post('mut_ket');

		// FILE
		$config['upload_path'] = './assets/gambar_inv_mutasi/';
		$config['allowed_types'] = 'jpg|jpeg|png|pdf';
		$config['max_size'] = 2048; // 2MB
		$config['overwrite'] = true;
		$thn = substr(date('Y'), 2, 2); $bln = date('m'); $date = date('d');
		$config['file_name'] = $thn.$bln.$date.'-'.$this->generateFileName();
		$this->load->library('upload',$config);
		$this->upload->initialize($config);

		if(!$this->upload->do_upload('mut_foto')) {
			$file = false; $msg = 'UKURAN / FORMAT FILE TIDAK DIDUKUNG!';
		}else{
			if($this->upload->do_upload('mut_foto')){
				$gbrBukti = $this->upload->data();
				$filefoto = $gbrBukti['file_name'];

				// HEADER
				$cek = $this->db->query("SELECT * FROM invoice_header WHERE no_invoice='$mut_noinv'")->row();
				if($cek->img_mutasi == null){
					$this->db->set('img_mutasi', $filefoto);
				}
				$this->db->set('inp_mutasi', date('Y-m-d H:i:s'));
				$this->db->set('cek_global', date('Y-m-d H:i:s'));
				$this->db->set('cek_mutasi', null);
				$this->db->set('acc_owner', 'N');
				$this->db->set('status_inv', 'Open');
				$this->db->where('no_invoice', $mut_noinv);
				$update = $this->db->update('invoice_header');

				// INPUT BAYAR
				if($update){
					// GET SALES
					if($cek->type == 'roll'){
						$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
							INNER JOIN m_perusahaan p ON h.id_perusahaan=p.id
							INNER JOIN m_sales s ON p.id_sales=s.id_sales
							WHERE h.no_invoice='$mut_noinv'
							GROUP BY s.id_sales")->row();
					}else{
						$idS = $this->db->query("SELECT s.id_sales FROM invoice_header h
							INNER JOIN m_pelanggan p ON h.id_perusahaan=p.id_pelanggan
							INNER JOIN m_sales s ON p.id_sales=s.id_sales
							WHERE h.no_invoice='$mut_noinv'
							GROUP BY s.id_sales")->row();
					}
					$h = [
						'type' => $cek->type,
						'id_sales' => $idS->id_sales,
						'id_pelanggan' => $cek->id_perusahaan,
						'no_invoice' => $mut_noinv,
						'tgl_bayar' => $mut_tgl,
						'file_mutasi' => $filefoto,
						'jumlah' => $mut_nominal,
						'ket_byr' => $mut_ket,
					];
					$file = $this->db->insert("invoice_bayar", $h);
					$msg = 'BERHASIL UPLOAD!';
				}
			}
		}

		return [
			'mut_noinv' => $mut_noinv,
			'file' => $file,
			'msg' => $msg,
		];
	}

	function accSakti(){
		$no_invoice = $_POST["no_invoice"];

		$this->db->set('cek_mutasi', date("Y-m-d H:i:s"));
		$this->db->set('acc_owner', 'Y');
		$this->db->where('no_invoice', $no_invoice);
		$data = $this->db->update('invoice_header');

		return [
			'data' => $data,
		];
	}

	function btnLatestUpdate()
	{
		$data = [
			'jenis' => 'LAPORAN PIUTANG',
			'user' => $this->session->userdata('username'),
			'level' => $this->session->userdata('level'),
			'update_at' => date("Y-m-d H:i:s"),
		];
		$latest = $this->db->insert("latest_update", $data);

		return [
			'data' => $latest,
		];
	}

	function btnPatokanRoll()
	{
		$t_cor = $_POST["t_cor"];
		$g_label = $_POST["g_label"];
		$width = $_POST["width"];
		$ptk = $_POST["ptk"];

		$cek = $this->db->query("SELECT*FROM m_roll_ptk WHERE t_cor='$t_cor' AND g_label='$g_label' AND width='$width'");
		if($ptk < 0){
			$data = false;
			$msg = "CEK INPUTAN!";
		}else{
			$aR = array(
				't_cor' => $t_cor,
				'g_label' => $g_label,
				'width' => $width,
				'ptk' => $ptk,
			);
			if($cek->num_rows() == 0){
				$data = $this->db->insert('m_roll_ptk', $aR);
				$msg = "BERHASIL!";
			}else{
				$this->db->set('ptk', $ptk);
				$this->db->where('t_cor', $t_cor);
				$this->db->where('g_label', $g_label);
				$this->db->where('width', $width);
				$data = $this->db->update('m_roll_ptk', $aR);
				$msg = "BERHASIL UPDATE!";
			}
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function addRollCorr()
	{
		$opsi = $_POST["opsi"];
		$tgl_pm = $_POST["tgl_pm"];
		$tgl_gudang = $_POST["tgl_gudang"];

		$db9 = $this->load->database('database_simroll', TRUE);
		if($opsi == 'pm'){
			$qR = $db9->query("SELECT*FROM m_timbangan WHERE tgl='$tgl_pm' AND nm_ker!='WP' AND status NOT IN ('0', '1', '3') ORDER BY roll");
			$tgl = $tgl_pm;
		}
		if($opsi == 'gudang'){
			$qR = $db9->query("SELECT t.* FROM m_timbangan t
			INNER JOIN pl p ON t.id_pl=p.id
			WHERE p.tgl='$tgl_gudang' AND t.nm_ker NOT IN ('WP','WS') AND t.cor_at IS NOT NULL AND t.cor_by IS NOT NULL
			ORDER BY t.nm_ker,t.g_label,t.width,t.pm,t.roll");
			$tgl = $tgl_gudang;
		}

		foreach($qR->result() as $r){
			$cek = $this->db->query("SELECT*FROM m_roll WHERE roll='$r->roll'"); //AND id_roll='$r->id'
			if($cek->num_rows() == 0){
				($opsi == 'pm') ? $o = 'PM' : $o = 'FG';
				if($r->status == 8){ //ppi atas
					$sLTd = 'CA';
				}else if($r->status == 9){ //ppi bawah
					$sLTd = 'CB';
				}else{
					$sLTd = 'CA';
				}
				$berat = $r->weight - $r->seset;
				$rL = array(
					't_cor' => $sLTd,
					'roll' => $r->roll,
					'i_tgl' => $tgl,
					'nm_ker' => $r->nm_ker,
					'g_label' => $r->g_label,
					'width' => $r->width,
					'diameter' => $r->diameter,
					'weight' => $berat,
					'joint' => $r->joint,
					'ket' => $r->ket,
					'status_r' => $r->status,
					'g_ac' => $r->g_ac,
					'rct' => $r->rct,
					'bi' => $r->bi,
					'cobb' => $r->cobb,
					'moisture' => $r->moisture,
					'roughness' => $r->roughness,
					'rm' => $r->rm,
					'dari' => $o,
					'created_at' => date('Y-m-d H:i:s'),
					'created_by' => $this->username,
					'id_roll' => $r->id,
				);
				$data = $this->db->insert("m_roll", $rL);
			}else{
				$data = true;
			}
		}
		$msg = 'BERHASIL!';

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

	function editRollCorr()
	{
		$id = $_POST["id"];
		$cab = $_POST["corcab"];
		$opsi = $_POST["pilihan"];
		$t_cor = $_POST["xHt_cor"];
		$nm_ker = $_POST["xHnm_ker"];
		$g_label = $_POST["xHg_label"];
		$width = $_POST["xHwidth"];

		if($opsi == 'Open' || $opsi == 'Close'){
			$this->db->set('status_p', $opsi);
		}else{
			$this->db->set('t_cor', $cab);
		}
		$this->db->where('id', $id);
		$data = $this->db->update('m_roll');
		if($data){
			// CEK PTK
			$qP = $this->db->query("SELECT*FROM m_roll_ptk WHERE t_cor='$t_cor' AND g_label='$g_label' AND width='$width'");
			if($qP->num_rows() == 0){
				$uPTK = "";
				$sPTK = "";
			}else{
				$ptk = $qP->row()->ptk;
				$uPTK = "AND (weight - seset) > '$ptk'";
				$sPTK = "AND (weight - seset) <= '$ptk'";
			}
			// UTUH
			$getWidth = $this->db->query("SELECT nm_ker,g_label,width,COUNT(width) as jml FROM m_roll
			WHERE status_p='Open' AND t_cor='$t_cor' AND nm_ker='$nm_ker' AND g_label='$g_label' AND width='$width' $uPTK
			GROUP BY nm_ker,width");
			if($getWidth->num_rows() == 0){
				$htmlUtuh ='-';
			}else{
				$htmlUtuh ='<button style="background:transparent;font-weight:bold;margin:0;padding:0;border:0" onclick="btnListRoll('."'".$t_cor."'".', '."'".$nm_ker."'".', '."'".$g_label."'".', '."'".round($width,2)."'".', '."'UTUH'".')">'.$getWidth->row()->jml.'</button>';
			}
			// SISA
			$getWSisa = $this->db->query("SELECT nm_ker,g_label,width,COUNT(width) as jml FROM m_roll
			WHERE status_p='Open' AND t_cor='$t_cor' AND nm_ker='$nm_ker' AND g_label='$g_label' AND width='$width' $sPTK
			GROUP BY nm_ker,width");
			if($getWSisa->num_rows() == 0 || $qP->num_rows() == 0){
				$htmlSisa = '-';
			}else{
				$htmlSisa = '<button style="background:transparent;font-weight:bold;margin:0;padding:0;border:0" onclick="btnListRoll('."'".$t_cor."'".', '."'".$nm_ker."'".', '."'".$g_label."'".', '."'".round($width,2)."'".', '."'SISA'".')">'.$getWSisa->row()->jml.'</button>';
			}
		}

		return [
			'data' => $data,
			'htmlUtuh' => $htmlUtuh,
			'htmlSisa' => $htmlSisa,
		];
	}

	function btnGunaSisa()
	{
		$tgl_guna = $_POST["tgl_guna"];
		$roll = $_POST["roll"];
		$guna = $_POST["guna"];
		$sisa = $_POST["sisa"];
		$ket = $_POST["ket"];

		// DATA
		$qR = $this->db->query("SELECT*FROM m_roll WHERE id='$roll'")->row();
		// CEK 
		$cek = $this->db->query("SELECT*FROM trs_so_guna g WHERE g.tgl='$tgl_guna' AND g.id_roll='$roll'");

		if($guna == 0 || $guna == ''){
			$data = false; $cRoll = false; $msg = 'CEK INPUTAN!';
		}else if($cek->num_rows() != 0){
			$data = false; $cRoll = false; $msg = 'PENGGUNAAN ROLL SUDAH ADA!';
		}else{
			$ay = array(
				'tgl' => $tgl_guna,
				'id_roll' => $roll,
				'roll' => $qR->roll,
				'pemakaian' => $guna,
				'sisa' => $sisa,
				'ket' => $ket,
				'created_at' => date("Y-m-d H:i:s"),
				'created_by' => $this->session->userdata('username'),
			);
			$data = $this->db->insert("trs_so_guna", $ay);
			if($data){
				// seset
				($qR->seset == 0) ? $seset = $guna : $seset = $qR->seset + $guna;
				$this->db->set('seset', $seset);
				$this->db->where('id', $roll);
				$uRoll = $this->db->update('m_roll');
				if($uRoll){
					// JIKA BERAT == SESET : DICLOSE
					$cR = $this->db->query("SELECT*FROM m_roll WHERE id='$roll'")->row();
					if($cR->weight == $cR->seset){
						$this->db->set('status_p', 'Close');
						$this->db->where('id', $roll);
						$cRoll = $this->db->update('m_roll');
					}else{
						$cRoll = true;
					}
				}
			}
			$msg = 'BERHASIL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
			'cRoll' => $cRoll,
		];
	}

	function delRollGuna()
	{
		$id_guna = $_POST["id"];
		$id_roll = $_POST["roll"];

		$qG = $this->db->query("SELECT*FROM trs_so_guna WHERE id='$id_guna'")->row();
		$qR = $this->db->query("SELECT*FROM m_roll WHERE id='$id_roll'")->row();

		// update seset
		$seset = $qR->seset - $qG->pemakaian;
		$this->db->set('status_p', 'Open');
		$this->db->set('seset', $seset);
		$this->db->where('id', $id_roll);
		$uRoll = $this->db->update('m_roll');
		if($uRoll){
			// delete guna
			$this->db->where('id', $id_guna);
			$data = $this->db->delete('trs_so_guna');
		}

		return [
			'uRoll' => $uRoll,
			'data' => $data,
		];
	}

	function addListRoll()
	{
		$tgl_guna = $_POST["tgl_guna"];
		$s_corr = $_POST["s_corr"];
		$s_gsm = $_POST["s_gsm"];
		$s_lebar = $_POST["s_lebar"];
		$s_roll = $_POST["s_roll"];
		$id_roll = $_POST["id"];
		$gR = $this->db->query("SELECT*FROM m_roll WHERE id='$id_roll'");

		$z = array(
			'l' => $gR->row()->nm_ker,
			'tgl' => $tgl_guna,
			'id_so_dtl' => 0,
			'id_roll' => $id_roll,
			'roll' => $gR->row()->roll,
			'creat_at' => date("Y-m-d H:i:s"),
			'creat_by' => $this->session->userdata('username'),
		);
		$data = $this->db->insert('trs_so_roll', $z);

		return [
			'data' => $data,
		];
	}

	function delListRoll()
	{
		$this->db->where('id', $_POST["id"]);
		$data = $this->db->delete('trs_so_roll');
		return [
			'data' => $data,
		];
	}

	function inputRollManual()
	{
		$corr = $_POST["m_corr"];
		$jenis = $_POST["m_jenis"];
		$gsm = $_POST["m_gsm"];
		$lebar = $_POST["m_lebar"];
		$diameter = $_POST["m_diameter"];
		$berat = $_POST["m_berat"];
		$joint = $_POST["m_joint"];
		$roll = $_POST["m_roll"];

		if($corr == '' || $jenis == '' || $gsm == '' || $lebar == '' || $diameter == '' || $berat == '' || $joint == '' || $roll == ''){
			$data = false; $msg = 'HARAP LENGKAPI FORM!';
		}else{
			$rL = array(
				't_cor' => $corr,
				'roll' => $roll,
				'i_tgl' => date("Y-m-d"),
				'nm_ker' => $jenis,
				'g_label' => $gsm,
				'width' => $lebar,
				'diameter' => $diameter,
				'weight' => $berat,
				'joint' => $joint,
				'ket' => 'INPUT MANUAL',
				'status_r' => 2,
				'g_ac' => 0,
				'rct' => 0,
				'bi' => 0,
				'cobb' => 0,
				'moisture' => 0,
				'rm' => 0,
				'dari' => 'IM',
				'created_at' => date('Y-m-d H:i:s'),
				'created_by' => $this->username,
				'id_roll' => 0,
			);
			$data = $this->db->insert("m_roll", $rL);
			$msg = 'BERHASIL INPUT ROLL!';
		}

		return [
			'data' => $data,
			'msg' => $msg,
		];
	}

}
