<?php
defined('BASEPATH') or exit('No direct script access allowed');
 
class Laporan extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('status') != "login") {
			redirect(base_url("Login"));
		}
		$this->load->model('m_master');
		$this->load->model('m_laporan');
		$this->load->model('m_fungsi');
	}

	function Rekap_omset()
	{

		$data = array(
			'judul' => "REKAP OMSET"
		);

		$this->load->view('header', $data);
		$this->load->view('Laporan/v_rekap_omset', $data);
		$this->load->view('footer');
	}

	function Laporan_Pengiriman()
	{
		$data = array(
			'judul' => "Laporan_Pengiriman"
		);
		$this->load->view('header', $data);
		$this->load->view('Laporan/v_lap_pengiriman', $data);
		$this->load->view('footer');
	}

	function cariListLaporan()
	{
		$html ='';
		$id_sales = $this->session->userdata('id_sales');
		$id_pelanggan = $_POST["id_pelanggan"];
		($id_pelanggan != "") ? $wCust = "AND p.id_perusahaan='$id_pelanggan'" : $wCust = '';
		$tgl1 = $_POST["tgl1"];
		$tgl2 = $_POST["tgl2"];

		
		if($id_sales == "" || $id_sales == null){
			$innerJoin = "";
			$whereSales = "";
		}else{
			$innerJoin = "INNER JOIN m_pelanggan c ON p.id_perusahaan=c.id_pelanggan";
			$whereSales = "AND c.id_sales='$id_sales'";
		}

		// TANGGAL
		$getRit = $this->db->query("SELECT tgl FROM pl_box p
		$innerJoin
		WHERE tgl BETWEEN '$tgl1' AND '$tgl2' $wCust $whereSales
		GROUP BY tgl");
		
		$html .= '<table style="width:100%">';
			if($getRit->num_rows() == 0){
				$html .= '<tr><td>TIDAK ADA PENGIRIMAN</td></tr>';
			}else{
				$totTimbangan = 0;
				foreach($getRit->result() as $t){
					$html .= '<tr><td style="border:0"><br></td></tr>
					<tr>
						<td style="border:0;font-weight:bold">'.strtoupper($this->m_fungsi->getHariIni($t->tgl)).', '.strtoupper($this->m_fungsi->tanggal_format_indonesia($t->tgl)).'</td>
					</tr>';
					// NOPOL
					$nopol = $this->db->query("SELECT p.tgl,p.no_pl_urut,p.no_kendaraan,p.kategori FROM pl_box p
					$innerJoin
					INNER JOIN m_rencana_kirim r ON p.no_pl_urut=r.rk_urut AND p.tgl=r.rk_tgl AND p.id_perusahaan=r.id_pelanggan AND p.id=r.id_pl_box
					WHERE p.tgl='$t->tgl' $wCust $whereSales
					GROUP BY p.tgl,p.no_pl_urut,p.no_kendaraan");
					$nn = 0;
					$hariTimbang = 0;
					foreach($nopol->result() as $n){
						$nn++;
						// CUSTOMER
						$cPelanggan = $this->db->query("SELECT*FROM pl_box p
						INNER JOIN m_pelanggan c ON p.id_perusahaan=c.id_pelanggan
						INNER JOIN m_rencana_kirim r ON p.no_pl_urut=r.rk_urut AND p.tgl=r.rk_tgl AND p.id_perusahaan=r.id_pelanggan AND p.id=r.id_pl_box
						WHERE p.tgl='$n->tgl' AND p.no_kendaraan='$n->no_kendaraan' AND p.no_pl_urut='$n->no_pl_urut' $wCust $whereSales
						GROUP BY p.id_perusahaan,p.no_pl_urut");
						($cPelanggan->num_rows() == 1) ? $cC = ' '.$cPelanggan->row()->nm_pelanggan : $cC = '';
						$html .= '<tr><td style="border:0"><br></td></tr>
						<tr>
							<td style="border:0">RIT '.$nn.', PENGIRIMAN BOX KE'.$cC.'</td>
						</tr>';

						$pp = 0;
						$sumQty = 0;
						$sumTimbang = 0;
						foreach($cPelanggan->result() as $p){
							$pp++;
							if($cPelanggan->num_rows() != 1){
								$html .= '<tr>
									<td style="border:0">'.$pp.'. '.$p->nm_pelanggan.'</td>
								</tr>';
							}
							// KIRIMAN
							$kiriman = $this->db->query("SELECT i.nm_produk,i.ukuran_sheet,SUM(r.qty_muat) AS sum_qty_muat,r.* FROM pl_box p
							$innerJoin
							INNER JOIN m_rencana_kirim r ON p.no_pl_urut=r.rk_urut AND p.tgl=r.rk_tgl AND p.id_perusahaan=r.id_pelanggan AND p.id=r.id_pl_box
							INNER JOIN m_produk i ON r.id_produk=i.id_produk
							WHERE p.tgl='$p->tgl' AND p.no_kendaraan='$p->no_kendaraan' AND p.no_pl_urut='$p->no_pl_urut' AND p.id_perusahaan='$p->id_perusahaan' $whereSales
							GROUP BY i.kategori,i.id_produk ORDER BY i.kategori,i.nm_produk");
							$gK = $this->db->query("SELECT i.kategori FROM pl_box p
							$innerJoin
							INNER JOIN m_rencana_kirim r ON p.no_pl_urut=r.rk_urut AND p.tgl=r.rk_tgl AND p.id_perusahaan=r.id_pelanggan AND p.id=r.id_pl_box
							INNER JOIN m_produk i ON r.id_produk=i.id_produk
							WHERE p.tgl='$p->tgl' AND p.no_kendaraan='$p->no_kendaraan' AND p.no_pl_urut='$p->no_pl_urut' AND p.id_perusahaan='$p->id_perusahaan' $whereSales
							GROUP BY i.kategori");
							foreach($kiriman->result() as $k){
								if($k->kategori == 'SHEET'){
									($k->c_uk == 1) ? $c_uk = $k->nm_produk.'. '.$k->ukuran_sheet : $c_uk = $k->nm_produk;
									$nm_produk = $c_uk;
									$ket = 'LEMBAR';
								}else{
									$nm_produk = $k->nm_produk;
									$ket = 'PCS';
								}
								if($gK->num_rows() == 1){
									$t_ket = '';
								}else{
									($k->kategori == 'SHEET') ? $t_ket = ' (SHEET)' : $t_ket = ' (BOX)';
								}
								($cPelanggan->num_rows() == 1 && $kiriman->num_rows() == 1) ? $kTot = '' : $kTot = '. TOTAL '.number_format($k->sum_qty_muat).' '.$ket;
								$html .= '<tr>
									<td style="border:0">- '.$nm_produk.$kTot.$t_ket.'</td>
								</tr>';
								$sumQty += $k->sum_qty_muat;
							}
						}
						// TOTAL DAN TIMBANGAN
						$timbangan = $this->db->query("SELECT*FROM m_jembatan_timbang WHERE tgl_t='$p->tgl' AND urut_t='$p->no_pl_urut' AND no_polisi='$p->no_kendaraan'");
						($timbangan->num_rows() == 0) ? $timbang = 0 : $timbang = $timbangan->row()->berat_bersih;
						($n->kategori == 'BOX') ? $nket = 'PCS' : $nket = 'LEMBAR';
						$html .= '<tr>
							<td style="border:0">TOTAL '.number_format($sumQty).' '.$nket.' / '.number_format($timbang).' KG</td>
						</tr>';
						$sumTimbang += $timbang;
						$hariTimbang += $sumTimbang;
					}
					// TOTAL HARI
					if($nopol->num_rows() != 1){
						$html .= '<tr><td style="border:0"><br></td></tr>
						<tr>
							<td style="border:0;font-weight:bold">TOTAL '.number_format($hariTimbang).' KG</td>
						</tr>';
					}
					$totTimbangan += $hariTimbang;
				}
				// TOTAL SEMUA
				if($tgl1 != $tgl2){
					$html .= '<tr><td style="border:0"><br></td></tr>
					<tr>
						<td style="border:0;font-weight:bold">TOTAL '.number_format($totTimbangan).' KG</td>
					</tr>';
				}
			}
		$html .= '</table>';
		echo json_encode([
			'html' => $html,
		]);
	}

	function lapOSDefisit()
	{
		$html = '';
		$id_sales = $this->session->userdata('id_sales');
		($id_sales == '' || $id_sales == null) ? $wIdSls = "" : $wIdSls = "AND s.id_sales='$id_sales'";
		// SALES
		$sales = $this->db->query("SELECT s.nm_sales,s.id_sales FROM trs_po p
		INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
		INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
		INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
		INNER JOIN m_sales s ON c.id_sales=s.id_sales
		WHERE p.status='Approve' AND p.status_kiriman='Open' $wIdSls
		GROUP BY s.nm_sales,s.id_sales");
		if($sales->num_rows() != 0){
			$html .= '<table style="color:#000;border-collapse: collapse">';
				$html .= '<tr>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold" colspan="4">DEFISIT PLAN DELIVERY</td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Defisit <span style="font-size:13px;font-style:italic">(m³)</span></td>
				</tr>';

				$xSumSTOKpcs = 0;
				$xSumSTOKkg = 0;
				$xSumDefisitpcs = 0;
				$xSumDefisitkg = 0;
				$xSumDefisitm3 = 0;

				$s0 = 0;
				foreach($sales->result() as $s){

					// PENGIRIMAN PER ITEM
					$kSaLes = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
					d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,i.ukuran_sheet_p,i.ukuran_sheet_l,i.flute
					FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
					INNER JOIN m_produk i ON d.id_produk=i.id_produk
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan AND r.id_pelanggan=c.id_pelanggan
					LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					GROUP BY d.id_produk,p.kode_po");
					$sumSLs = 0;
					$sumBBSLs = 0;
					$sumKKSLs = 0;
					$allDefSalesPCS = 0;
					$allDefSalesBB = 0;
					foreach($kSaLes->result() as $s1Ls){
						if($s1Ls->exp_kk >= 0){
							$iKirim = ($s1Ls->tot_muat == null) ? 0 : $s1Ls->tot_muat;
							$iRetur = ($s1Ls->retur == null) ? 0 : $s1Ls->retur;
							$iPengiriman = $s1Ls->qty - ($iKirim - $iRetur);
							$sumSLs += ($iPengiriman <= 0) ? 0 : $iPengiriman;
							$sumBBSLs += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $s1Ls->bb);
						}else{
							$iPengiriman = 0;
						}
						// DEFISIT
						$DefSales = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
						(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
						s.* FROM trs_dev_sys s
						INNER JOIN trs_po_detail d ON s.id_po_header=d.id
						WHERE d.kode_po='$s1Ls->kode_po' AND s.id_pelanggan='$s1Ls->id_pelanggan' AND s.id_produk='$s1Ls->id_produk'
						AND NOT EXISTS (
						SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
						)
						GROUP BY s.id_dev");
						$sumDefSales = 0;
						$sumDefSalesbb = 0;
						if($DefSales->num_rows() != 0 && $iPengiriman > 0){
							foreach($DefSales->result() as $dfc){
								if($dfc->kiriman != null){
									$dfcc = $dfc->qty_plan - $dfc->kiriman;
									$sumDefSales += ($dfcc <= 0) ? 0 : $dfcc;
									$sumDefSalesbb += ($dfcc <= 0) ? 0 : round($dfcc * $dfc->bb);
								}
							}
						}
						// DEFISIT
						if($iPengiriman > $sumDefSales){
							$intDefSalesPCS = $sumDefSales;
							$allDefSalesPCS += $sumDefSales;
							$allDefSalesBB += $sumDefSalesbb;
						}else{
							$intDefSalesPCS = ($iPengiriman <= 0) ? 0 : $iPengiriman;
							$allDefSalesPCS += ($iPengiriman <= 0) ? 0 : $iPengiriman;
							$allDefSalesBB += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $s1Ls->bb);
						}
						// KUBIKASI
						if($s1Ls->flute == 'BF'){
							$tLs2 = 0.3;
						}else if($s1Ls->flute == 'CF'){
							$tLs2 = 0.4;
						}else{
							$tLs2 = 0.7;
						}
						($intDefSalesPCS <= 0) ? $intS2 = 0 : $intS2 = ($intDefSalesPCS <= 0) ? 0 : $intDefSalesPCS;
						($intDefSalesPCS <= 0) ? $tDF2 = 0 : $tDF2 = ($s1Ls->ukuran_sheet_p / 1000) * ($s1Ls->ukuran_sheet_l / 1000) * $tLs2;
						$sumKKSLs += round(($tDF2 * $intS2) / 100,2);
					}
					// %%
					($allDefSalesPCS > 0) ? $pengOSWily = number_format($allDefSalesPCS,0,',','.') : $pengOSWily = 0;
					($allDefSalesBB > 0) ? $pengBBWily = number_format($allDefSalesBB,0,',','.') : $pengBBWily = 0;

					// STOK DAN BB
					$kSaLes2 = $this->db->query("SELECT d.id_produk FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan AND r.id_pelanggan=c.id_pelanggan
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					GROUP BY d.id_produk");
					$sumSLSStok = 0;
					$wLsStok = 0;
					foreach($kSaLes2->result() as $s1Ls2){
						$qS2s = $this->db->query("SELECT g.stok_akhir,sub.berat_bersih FROM m_gudang_v3 g
						INNER JOIN m_pelanggan c ON g.id_pelanggan=c.id_pelanggan
						INNER JOIN (
							SELECT a.id_produk, a.id_pelanggan, i.berat_bersih, MAX(tgl) AS max_tgl, MAX(id) AS max_id FROM m_gudang_v3 a
							INNER JOIN m_produk i ON a.id_produk=i.id_produk WHERE a.stat_s='On' GROUP BY id_produk
						) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
						WHERE g.id_produk='$s1Ls2->id_produk' AND g.stok_akhir>'0' AND g.stat_s='On'");
						$sumSLSStok += ($qS2s->num_rows() > 0) ? $qS2s->row()->stok_akhir : 0;
						$wLsStok += ($qS2s->num_rows() > 0) ? round($qS2s->row()->stok_akhir * $qS2s->row()->berat_bersih) : 0;
					}
					$sLStok = ($sumSLSStok == 0) ? '-' : number_format($sumSLSStok,0,',','.');
					$wLsStok2 = ($wLsStok == 0) ? '-' : number_format($wLsStok,0,',','.');

					// REMINDER COUNT 7 HARI
					$sHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
					GROUP BY c.id_sales");
					if($sHari7->num_rows() != 0){
						$sTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$sHari7->row()->hari7.'</span>';
					}else{
						$sTxt7 = '';
					}

					$s0++;
					$s0s = 's-'.$s0.'-'.$s->id_sales;
					$html .= '<tr class="tr0">
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px" colspan="4">
							<input type="hidden" id="ts111" value="">
							<button class="btn btn-xs ab111 b111-'.$s0s.' btn-success" style="padding:1px 5px" onclick="btnP1('."'".$s0s."'".')">
								<i style="font-size:8px" class="fas af111 f111-'.$s0s.' fa-plus"></i>
							</button>&nbsp
							'.$s->nm_sales.$sTxt7.'
						</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$sLStok.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$wLsStok2.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$pengOSWily.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$pengBBWily.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$sumKKSLs.'</td>
					</tr>';
					// WILAYAH
					$wilayah = $this->db->query("SELECT v.*,k.* FROM trs_po p
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
					INNER JOIN m_provinsi v ON c.prov=v.prov_id
					INNER JOIN m_kab k ON c.kab=k.kab_id
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					GROUP BY v.prov_id,c.kab
					ORDER BY v.prov_name,k.kab_name");
					if($wilayah->num_rows() != 0){

						// TITLE
						$html .= '<tr class="tr111 t111'.$s0s.'" style="display:none">
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-right:0;text-align:center;padding:5px">WILAYAH</td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-left:0;text-align:center;padding:5px" colspan="3"></td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(m³)</span></td>
						</tr>';

						$w0 = 0;
						foreach($wilayah->result() as $w){

							// PENGIRIMAN PER ITEM
							$kWilayah = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
							d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,i.ukuran_sheet_p,i.ukuran_sheet_l,i.flute
							FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND c.prov='$w->prov_id' AND c.kab='$w->kab_id'
							GROUP BY d.id_produk,p.kode_po");
							$sumWily = 0;
							$sumBBWily = 0;
							$sumKKWily = 0;
							$allDefWillPCS = 0;
							$allDefWillBB = 0;
							foreach($kWilayah->result() as $wil){
								if($wil->exp_kk >= 0){
									$iKirim = ($wil->tot_muat == null) ? 0 : $wil->tot_muat;
									$iRetur = ($wil->retur == null) ? 0 : $wil->retur;
									$iPengiriman = $wil->qty - ($iKirim - $iRetur);
									$sumWily += ($iPengiriman <= 0) ? 0 : $iPengiriman;
									$sumBBWily += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $wil->bb);
								}else{
									$iPengiriman = 0;
								}
								// DEFISIT
								$DefWill = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
								(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
								s.* FROM trs_dev_sys s
								INNER JOIN trs_po_detail d ON s.id_po_header=d.id
								WHERE d.kode_po='$wil->kode_po' AND s.id_pelanggan='$wil->id_pelanggan' AND s.id_produk='$wil->id_produk'
								AND NOT EXISTS (
								SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
								)
								GROUP BY s.id_dev");
								$sumDefWill = 0;
								$sumDefWillbb = 0;
								if($DefWill->num_rows() != 0 && $iPengiriman > 0){
									foreach($DefWill->result() as $dfc){
										if($dfc->kiriman != null){
											$dfcc = $dfc->qty_plan - $dfc->kiriman;
											$sumDefWill += ($dfcc <= 0) ? 0 : $dfcc;
											$sumDefWillbb += ($dfcc <= 0) ? 0 : round($dfcc * $dfc->bb);
										}
									}
								}
								// DEFISIT
								if($iPengiriman > $sumDefWill){
									$intDefWillPCS = $sumDefWill;
									$allDefWillPCS += $sumDefWill;
									$allDefWillBB += $sumDefWillbb;
								}else{
									$intDefWillPCS = ($iPengiriman <= 0) ? 0 : $iPengiriman;
									$allDefWillPCS += ($iPengiriman <= 0) ? 0 : $iPengiriman;
									$allDefWillBB += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $wil->bb);
								}
								// KUBIKASI
								if($wil->flute == 'BF'){
									$tTW2 = 0.3;
								}else if($wil->flute == 'CF'){
									$tTW2 = 0.4;
								}else{
									$tTW2 = 0.7;
								}
								($intDefWillPCS <= 0) ? $intS2 = 0 : $intS2 = ($intDefWillPCS <= 0) ? 0 : $intDefWillPCS;
								($intDefWillPCS <= 0) ? $tDF2 = 0 : $tDF2 = ($wil->ukuran_sheet_p / 1000) * ($wil->ukuran_sheet_l / 1000) * $tTW2;
								$sumKKWily += round(($tDF2 * $intS2) / 100,2);
							}
							// %%
							($allDefWillPCS > 0) ? $pengOSWily = number_format($allDefWillPCS,0,',','.') : $pengOSWily = 0;
							($allDefWillBB > 0) ? $pengBBWily = number_format($allDefWillBB,0,',','.') : $pengBBWily = 0;

							// STOK DAN BB
							$bWilt3 = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk, d.id_produk FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND c.prov='$w->prov_id' AND c.kab='$w->kab_id'
							GROUP BY d.id_produk");
							$sumWPCSStok = 0;
							$sumWBBCust3 = 0;
							foreach($bWilt3->result() as $bWw3){
								if($bWw3->exp_kk >= 0){
									$bWst3 = $this->db->query("SELECT g.stok_akhir,sub.berat_bersih FROM m_gudang_v3 g
									INNER JOIN m_pelanggan c ON g.id_pelanggan=c.id_pelanggan
									INNER JOIN (
										SELECT a.id_produk, a.id_pelanggan, i.berat_bersih, MAX(tgl) AS max_tgl, MAX(id) AS max_id FROM m_gudang_v3 a
										INNER JOIN m_produk i ON a.id_produk=i.id_produk WHERE a.stat_s='On' GROUP BY id_produk
									) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
									WHERE g.id_produk='$bWw3->id_produk' AND g.stok_akhir>'0' AND g.stat_s='On'");
									$sumWPCSStok += ($bWst3->num_rows() > 0) ? $bWst3->row()->stok_akhir : 0;
									$sumWBBCust3 += ($bWst3->num_rows() > 0) ? round($bWst3->row()->stok_akhir * $bWst3->row()->berat_bersih) : 0;
								}
							}
							$wStok = ($sumWPCSStok == 0) ? '-' : number_format($sumWPCSStok,0,',','.');
							$wlBStok2 = ($sumWBBCust3 == 0) ? '-' : number_format($sumWBBCust3,0,',','.');

							// REMINDER COUNT 7 HARI
							$wHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND c.prov='$w->prov_id' AND c.kab='$w->kab_id'
							AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
							GROUP BY c.prov,c.kab");
							if($wHari7->num_rows() != 0){
								$wTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$wHari7->row()->hari7.'</span>';
							}else{
								$wTxt7 = '';
							}

							$w0++;
							$w0w = 'w-'.$s0.'-'.$w0;
							$html .= '<tr class="tr111 t111'.$s0s.'" style="vertical-align:top;display:none">
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px 5px 5px 15px">
									<input type="hidden" id="ts222" value="">
									<button class="btn btn-xs ab222 b222-'.$w0w.' btn-info" style="padding:1px 5px" onclick="btnP2('."'".$w0w."'".')">
										<i style="font-size:8px" class="fas af222 f222-'.$w0w.' fa-plus"></i>
									</button>
									'.$w->prov_name.'
								</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px" colspan="3">'.$w->kab_name.$wTxt7.'</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px;text-align:right">'.$wStok.'</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px;text-align:right">'.$wlBStok2.'</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px;text-align:right">'.$pengOSWily.'</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px;text-align:right">'.$pengBBWily.'</td>
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px;text-align:right">'.$sumKKWily.'</td>
							</tr>';
							// CUSTOMER
							$customer = $this->db->query("SELECT p.id_pelanggan,c.nm_pelanggan,c.attn FROM trs_po p
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND c.prov='$w->prov_id' AND c.kab='$w->kab_id'
							GROUP BY c.id_pelanggan
							ORDER BY c.nm_pelanggan,c.attn");
							if($customer->num_rows() != 0){

								// TITLE
								$html .= '<tr class="tr222 c222'.$w0w.'" style="display:none">
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-right:0;text-align:center;padding:5px">CUSTOMER</td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-left:0;text-align:center;padding:5px" colspan="3"></td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
									<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(m³)</span></td>
								</tr>';

								$c0 = 0;
								foreach($customer->result() as $c){

									// PENGIRIMAN PER ITEM
									$kCust = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
									d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,i.ukuran_sheet_p,i.ukuran_sheet_l,i.flute
									FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$c->id_pelanggan'
									GROUP BY d.id_produk,p.kode_po");
									$sumCust = 0;
									$sumBBCust = 0;
									$sumKKCust = 0;
									$allDefCustPCS = 0;
									$allDefCustBB = 0;
									foreach($kCust->result() as $czi){
										if($czi->exp_kk >= 0){
											$iKirim = ($czi->tot_muat == null) ? 0 : $czi->tot_muat;
											$iRetur = ($czi->retur == null) ? 0 : $czi->retur;
											$iPengiriman = $czi->qty - ($iKirim - $iRetur);
											$sumCust += ($iPengiriman <= 0) ? 0 : $iPengiriman;
											$sumBBCust += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $czi->bb);
										}else{
											$iPengiriman = 0;
										}
										// DEFISIT
										$DefCust = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
										(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
										s.* FROM trs_dev_sys s
										INNER JOIN trs_po_detail d ON s.id_po_header=d.id
										WHERE d.kode_po='$czi->kode_po' AND s.id_pelanggan='$czi->id_pelanggan' AND s.id_produk='$czi->id_produk'
										AND NOT EXISTS (
										SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
										)
										GROUP BY s.id_dev");
										$sumDefCust = 0;
										$sumDefCustbb = 0;
										if($DefCust->num_rows() != 0 && $iPengiriman > 0){
											foreach($DefCust->result() as $dfc){
												if($dfc->kiriman != null){
													$dfcc = $dfc->qty_plan - $dfc->kiriman;
													$sumDefCust += ($dfcc <= 0) ? 0 : $dfcc;
													$sumDefCustbb += ($dfcc <= 0) ? 0 : round($dfcc * $dfc->bb);
												}
											}
										}
										// DEFISIT
										if($iPengiriman > $sumDefCust){
											$intDefCustPCS = $sumDefCust;
											$allDefCustPCS += $sumDefCust;
											$allDefCustBB += $sumDefCustbb;
										}else{
											$intDefCustPCS = ($iPengiriman <= 0) ? 0 : $iPengiriman;
											$allDefCustPCS += ($iPengiriman <= 0) ? 0 : $iPengiriman;
											$allDefCustBB += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $czi->bb);
										}
										// KUBIKASI
										if($czi->flute == 'BF'){
											$tIT2 = 0.3;
										}else if($czi->flute == 'CF'){
											$tIT2 = 0.4;
										}else{
											$tIT2 = 0.7;
										}
										($intDefCustPCS <= 0) ? $intS2 = 0 : $intS2 = ($intDefCustPCS <= 0) ? 0 : $intDefCustPCS;
										($intDefCustPCS <= 0) ? $tDF2 = 0 : $tDF2 = ($czi->ukuran_sheet_p / 1000) * ($czi->ukuran_sheet_l / 1000) * $tIT2;
										$sumKKCust += round(($tDF2 * $intS2) / 100,2);
									}
									// %%
									($allDefCustPCS > 0) ? $pengOSCust = number_format($allDefCustPCS,0,',','.') : $pengOSCust = 0;
									($allDefCustBB > 0) ? $pengBBCust = number_format($allDefCustBB,0,',','.') : $pengBBCust = 0;

									// STOK DAN BB
									$bCustt2 = $this->db->query("SELECT d.id_produk FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$c->id_pelanggan'
									GROUP BY d.id_produk");
									$sumSPCSStok = 0;
									$sumSBBCust2 = 0;
									foreach($bCustt2->result() as $bbsc2){
										$bCst2 = $this->db->query("SELECT g.stok_akhir,sub.berat_bersih FROM m_gudang_v3 g
										INNER JOIN m_pelanggan c ON g.id_pelanggan=c.id_pelanggan
										INNER JOIN (
											SELECT a.id_produk, a.id_pelanggan, i.berat_bersih, MAX(tgl) AS max_tgl, MAX(id) AS max_id FROM m_gudang_v3 a
											INNER JOIN m_produk i ON a.id_produk=i.id_produk WHERE a.stat_s='On' GROUP BY id_produk
										) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
										WHERE g.id_produk='$bbsc2->id_produk' AND g.stok_akhir>'0' AND g.stat_s='On'");
										$sumSPCSStok += ($bCst2->num_rows() > 0) ? $bCst2->row()->stok_akhir : 0;
										$sumSBBCust2 += ($bCst2->num_rows() > 0) ? round($bCst2->row()->stok_akhir * $bCst2->row()->berat_bersih) : 0;
									}
									$cStok = ($sumSPCSStok == 0) ? '-' : number_format($sumSPCSStok,0,',','.');
									$cBStok2 = ($sumSBBCust2 == 0) ? '-' : number_format($sumSBBCust2,0,',','.');

									// REMINDER COUNT 7 HARI
									$cHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$c->id_pelanggan'
									AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
									GROUP BY p.id_pelanggan");
									if($cHari7->num_rows() != 0){
										$cTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$cHari7->row()->hari7.'</span>';
									}else{
										$cTxt7 = '';
									}

									$c0++;
									$c0c = 'c-'.$s0.'-'.$w0.'-'.$c0;
									($c->attn == "-" || $c->attn == "") ? $atZ = '' : $atZ = '<div style="padding-left:22px">'.$c->attn.'</div>';
									$html .= '<tr class="tr222 c222'.$w0w.'" style="vertical-align:top;display:none">
										<td style="background:#ddd;border:1px solid #aaa;padding:5px 5px 5px 25px" colspan="4">
											<input type="hidden" id="ts333" value="">
											<button class="btn btn-xs ab333 b333-'.$c0c.' btn-info" style="padding:1px 5px" onclick="btnP3('."'".$c0c."'".')">
												<i style="font-size:8px" class="fas af333 f333-'.$c0c.' fa-plus"></i>
											</button>
											'.$c->nm_pelanggan.$cTxt7.$atZ.'
										</td>
										<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$cStok.'</td>
										<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$cBStok2.'</td>
										<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$pengOSCust.'</td>
										<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$pengBBCust.'</td>
										<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$sumKKCust.'</td>
									</tr>';
									// ITEM
									$produk = $this->db->query("SELECT p.id_pelanggan,i.* FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$c->id_pelanggan'
									GROUP BY i.kategori,i.nm_produk,i.ukuran,i.ukuran_sheet,i.flute,i.id_produk");
									if($produk->num_rows() != 0){

										// TITLE
										$html .= '<tr class="tr333 n333'.$c0c.'" style="display:none">
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">ITEM</td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">UK. SHEET</td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px 15px">F</td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">BB</td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
											<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(m³)</span></td>
										</tr>';

										$p0 = 0;
										foreach($produk->result() as $p){
											// PENGIRIMAN PER ITEM
											$kItem = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
											d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,i.ukuran_sheet_p,i.ukuran_sheet_l,i.flute
											FROM trs_po p
											INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
											INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
											INNER JOIN m_produk i ON d.id_produk=i.id_produk
											INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
											LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
											WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND d.id_produk='$p->id_produk'
											GROUP BY d.id_produk,p.kode_po");
											$sumItem = 0;
											$sumBBItem = 0;
											$sumKKItem = 0;
											$allDefItemPCS = 0;
											$allDefItemBB = 0;
											foreach($kItem->result() as $ki){
												if($ki->exp_kk >= 0){
													$iKirim = ($ki->tot_muat == null) ? 0 : $ki->tot_muat;
													$iRetur = ($ki->retur == null) ? 0 : $ki->retur;
													$iPengiriman = $ki->qty - ($iKirim - $iRetur);
													$sumItem += ($iPengiriman <= 0) ? 0 : $iPengiriman;
													$sumBBItem += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $ki->bb);
												}else{
													$iPengiriman = 0;
												}

												// DEFISIT
												$DefItem = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
												(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
												s.* FROM trs_dev_sys s
												INNER JOIN trs_po_detail d ON s.id_po_header=d.id
												WHERE d.kode_po='$ki->kode_po' AND s.id_pelanggan='$ki->id_pelanggan' AND s.id_produk='$ki->id_produk'
												AND NOT EXISTS (
												SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
												)
												GROUP BY s.id_dev");
												$sumDefItem = 0;
												$sumDefItembb = 0;
												if($DefItem->num_rows() != 0 && $iPengiriman > 0){
													foreach($DefItem->result() as $dfc){
														if($dfc->kiriman != null){
															$dfcc = $dfc->qty_plan - $dfc->kiriman;
															$sumDefItem += ($dfcc <= 0) ? 0 : $dfcc;
															$sumDefItembb += ($dfcc <= 0) ? 0 : round($dfcc * $dfc->bb);
														}
													}
												}
												// DEFISIT
												if($iPengiriman > $sumDefItem){
													$intDefItemPCS = $sumDefItem;
													$allDefItemPCS += $sumDefItem;
													$allDefItemBB += $sumDefItembb;
												}else{
													$intDefItemPCS = ($iPengiriman <= 0) ? 0 : $iPengiriman;
													$allDefItemPCS += ($iPengiriman <= 0) ? 0 : $iPengiriman;
													$allDefItemBB += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $ki->bb);
												}
												// KUBIKASI
												if($ki->flute == 'BF'){
													$tT2 = 0.3;
												}else if($ki->flute == 'CF'){
													$tT2 = 0.4;
												}else{
													$tT2 = 0.7;
												}
												($intDefItemPCS <= 0) ? $intS2 = 0 : $intS2 = ($intDefItemPCS <= 0) ? 0 : $intDefItemPCS;
												($intDefItemPCS <= 0) ? $tDF2 = 0 : $tDF2 = ($ki->ukuran_sheet_p / 1000) * ($ki->ukuran_sheet_l / 1000) * $tT2;
												$sumKKItem += round(($tDF2 * $intS2) / 100,2);
											}
											// %%
											($allDefItemPCS > 0) ? $pengOS = number_format($allDefItemPCS,0,',','.') : $pengOS = 0;
											($allDefItemBB > 0) ? $pengBB = number_format($allDefItemBB,0,',','.') : $pengBB = 0;

											// CEK STOK GUDANG PER ITEM
											$qq3 = $this->db->query("SELECT*FROM m_gudang_v3 g WHERE g.id_pelanggan='$p->id_pelanggan' AND g.id_produk='$p->id_produk' AND g.stat_s='On' ORDER BY g.tgl DESC, g.id DESC LIMIT 1");
											($qq3->num_rows() == 0) ? $iStok = '-' : $iStok = number_format($qq3->row('stok_akhir'),0,',','.');
											($qq3->num_rows() == 0) ? $bStok = '-' : $bStok = number_format($qq3->row('stok_akhir') * $p->berat_bersih,0,',','.');

											// REMINDER COUNT 7 HARI
											$iHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
											INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
											INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
											WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$p->id_pelanggan' and d.id_produk='$p->id_produk'
											AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
											GROUP BY d.id_produk");
											if($iHari7->num_rows() != 0){
												$iTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$iHari7->row()->hari7.'</span>';
											}else{
												$iTxt7 = '';
											}

											$p0++;
											$p0p = 'c-'.$s0.'-'.$w0.'-'.$c0.'-'.$p0;
											(strlen($p->nm_produk) >= 35) ? $dv1 = '<div style="width:300px;white-space:normal">' : $dv1 = '';
											(strlen($p->nm_produk) >= 35) ? $dv2 = '</div>' : $dv2 = '';
											($p->kategori == 'K_BOX') ? $txtKET = '' : $txtKET = '[SHEET] '; //colspan="2"  - '.$s->id_sales.' || '.$p->id_pelanggan.' || '.$p->id_produk.'
											$html .= '<tr class="tr333 n333'.$c0c.'" style="vertical-align:top;display:none">
												<td style="border:1px solid #aaa;padding:5px 5px 5px 35px">
													<input type="hidden" id="ts444" value="">
													<div style="display:flex">
														<div style="padding-right:5px">
															<button class="btn btn-xs ab444 b444-'.$p0p.' btn-info" style="padding:1px 5px" onclick="btnP4('."'".$p0p."'".')">
																<i style="font-size:8px" class="fas af444 f444-'.$p0p.' fa-plus"></i>
															</button>
														</div>
														'.$dv1.$txtKET.$p->nm_produk.'&nbsp<div style="display:inline-block">'.$iTxt7.'</div>'.$dv2.'
													</div>
												</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:center">'.strtolower($p->ukuran_sheet).'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$p->flute.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$p->berat_bersih.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$iStok.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$bStok.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$pengOS.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$pengBB.'</td>
												<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$sumKKItem.'</td>
											</tr>';
											// NO. PO
											$noPO = $this->db->query("SELECT i.id_produk,i.ukuran_sheet_p,i.ukuran_sheet_l,i.flute,p.id AS id_po,d.qty,d.bb,DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_po,p.* FROM trs_po p
											INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
											INNER JOIN m_rencana_kirim r ON p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk AND p.kode_po=r.rk_kode_po
											INNER JOIN m_produk i ON d.id_produk=i.id_produk
											INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
											WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND i.id_produk='$p->id_produk'
											GROUP BY p.tgl_po,p.kode_po");
											if($noPO->num_rows() != 0){

												// TITLE
												$html .= '<tr class="tr444 p444'.$p0p.'" style="display:none">
													<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-right:0;text-align:center;padding:5px">NO. PO</td>
													<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;border-left:0;text-align:center;padding:5px" colspan="5"></td>
													<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
													<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
													<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(m³)</span></td>
												</tr>';

												$n0 = 0;
												foreach($noPO->result() as $n){
													$n0++;
													// PENGIRIMAN PER PO
													$kirim = $this->m_fungsi->kiriman($n->kode_po, $n->id_produk, $n->qty);
													$sisa = $kirim["sisa2"];
													$bb = round($kirim["sisa2"] * $n->bb);
													($sisa <= 0) ? $OSSys = 0 : $OSSys = $sisa;

													// DEFISIT
													$DefNOPO = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
													(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
													s.* FROM trs_dev_sys s
													INNER JOIN trs_po_detail d ON s.id_po_header=d.id
													WHERE d.kode_po='$n->kode_po' AND s.id_pelanggan='$n->id_pelanggan' AND s.id_produk='$n->id_produk'
													AND NOT EXISTS (
													SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
													)
													GROUP BY s.id_dev");
													$sumDefNOPO = 0;
													$sumDefNOPObb = 0;
													if($DefNOPO->num_rows() != 0 && $OSSys > 0){
														foreach($DefNOPO->result() as $dfi){
															if($dfi->kiriman != null){
																$df2Is = $dfi->qty_plan - $dfi->kiriman;
																$sumDefNOPO += ($df2Is <= 0) ? 0 : $df2Is;
																$sumDefNOPObb += ($df2Is <= 0) ? 0 : round($df2Is * $dfi->bb);
															}
														}
													}
													if($OSSys > $sumDefNOPO){
														$sumTDefNOPO = $sumDefNOPO;
														$sumTDefNOPObb = $sumDefNOPObb;
													}else{
														$sumTDefNOPO = $sisa;
														$sumTDefNOPObb = $bb;
													}
													($sumTDefNOPO <= 0) ? $txtSisa = str_replace('-','+',number_format($sumTDefNOPO,0,',','.')) : $txtSisa = number_format($sumTDefNOPO,0,',','.');
													($sumTDefNOPO <= 0) ? $txtBB = 0 : $txtBB = number_format($sumTDefNOPObb,0,',','.');
													
													// TIMER EXPIRED PO
													if($n->expired_po != null && $n->status_app3 == 'Y'){
														$dExp = date('Y-m-d', strtotime('+'.$n->expired_po.' days', strtotime(substr($n->time_app3,0,10))));
														$dExpDiff = strtotime($dExp) - strtotime(date('Y-m-d'));
														$dExpHari = floor($dExpDiff/60/60/24);
														($dExpHari == 0) ? $dxDays = '' : $dxDays = ' '.$dExpHari.' HARI';
														($dExpHari <= 0) ? $dXWaktu = 'BESOK EXPIRED' : $dXWaktu = '-'.$dxDays;
														if($n->exp_po < 0){
															$txtExp = str_replace('-','+',$n->exp_po);
															$expPO = '<span class="bg-danger" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$txtExp.' EXPIRED</span>';
														}else{
															($dExpHari <= 7) ? $tct = 'warning' : $tct = 'secondary';
															$expPO = '<span class="bg-'.$tct.'" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$dXWaktu.'</span>';
														}
													}else{
														$expPO = '';
													}

													// KUBIKASI
													if($n->flute == 'BF'){
														$tt = 0.3;
													}else if($n->flute == 'CF'){
														$tt = 0.4;
													}else{
														$tt = 0.7;
													}
													($sumTDefNOPO <= 0) ? $intSisa = 0 : $intSisa = $sumTDefNOPO;
													($sumTDefNOPO <= 0) ? $txtDF = 0 : $txtDF = ($n->ukuran_sheet_p / 1000) * ($n->ukuran_sheet_l / 1000) * $tt;
													$kbmp = round(($txtDF * $intSisa) / 100,2);

													$html .= '<tr class="tr444 p444'.$p0p.'" style="display:none">
														<td style="border:1px solid #aaa;padding:5px 5px 5px 45px" colspan="6">
															<b>'.$n0.'.</b> '.$n->kode_po.' <span class="bg-primary" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.substr($n->time_app3,0,10).'</span> '.$expPO.'
														</td>
														<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$txtSisa.'</td>
														<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$txtBB.'</td>
														<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$kbmp.'</td>
													</tr>';
													if($noPO->num_rows() == $n0){
														$html .= '<tr class="tr444 p444'.$p0p.'" style="display:none">
															<td style="background:#ddd;color:#ddd;border:1px solid #aaa;padding:5px" colspan="9">-</td>
														</tr>';
													}
												}
											}
										}
									}
								}
							}
						}
					}
					$xSumSTOKpcs += $sumSLSStok;
					$xSumSTOKkg += $wLsStok;
					$xSumDefisitpcs += $allDefSalesPCS;
					$xSumDefisitkg += $allDefSalesBB;
					$xSumDefisitm3 += $sumKKSLs;
				}
				// TOTAL
				$html .= '<tr>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa" colspan="4"></td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($xSumSTOKpcs, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($xSumSTOKkg, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($xSumDefisitpcs, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($xSumDefisitkg, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.$xSumDefisitm3.'</td>
				</tr>';
			$html .= '</table>';
		}

		echo json_encode(array(
			'html' => $html,
		));
	}

	function lapOSGenStok()
	{
		$html = '';
		
		$id_sales = $this->session->userdata('id_sales');
		$getSls = $this->db->query("SELECT c.id_sales FROM m_produk r
		INNER JOIN m_produk_mnl l ON r.id_mnl=l.id_mnl
		INNER JOIN m_pelanggan c ON r.no_customer=c.id_pelanggan
		GROUP BY c.id_sales");
		if($getSls->num_rows() == 0){
			($id_sales == '' || $id_sales == null) ? $wIdSls = "" : $wIdSls = "AND s.id_sales='$id_sales'";
		}else{
			$wINsls = '';
			$wINsls .= "AND s.id_sales IN (";
				$wSS = 0;
				foreach($getSls->result() as $s11){
					$wSS++;
					$wINsls .= "'$s11->id_sales'";
					if($wSS != $getSls->num_rows()){
						$wINsls .= ', ';
					}
				}
			$wINsls .= ")";
			($id_sales == '' || $id_sales == null) ? $wIdSls = $wINsls : $wIdSls = "AND s.id_sales='$id_sales'";
		}

		$sales = $this->db->query("SELECT s.nm_sales,s.id_sales FROM trs_po p
		INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
		INNER JOIN m_sales s ON c.id_sales=s.id_sales
		WHERE p.status='Approve' AND p.status_kiriman='Open' $wIdSls
		GROUP BY s.nm_sales,s.id_sales
		UNION
		SELECT s.nm_sales,s.id_sales FROM trs_po p
		INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
		INNER JOIN m_sales s ON c.id_sales=s.id_sales
		WHERE p.status='Close' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14') $wIdSls
		GROUP BY s.nm_sales,s.id_sales");

		if($sales->num_rows() != 0){
			$html .= '<table style="margin-top:12px;color:#000;border-collapse: collapse">';
				$html .= '<tr>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold">GENERAL STOK</td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
				</tr>';
				
				$sl0 = rand(0,100);
				$allSTOK = 0;
				foreach($sales->result() as $s){

					// TAMPIL DATA PER ITEM
					$produk = $this->db->query("SELECT s.id_sales,p.id_pelanggan,l.* FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_produk i ON d.id_produk=i.id_produk
					INNER JOIN m_produk_mnl l ON i.id_mnl=l.id_mnl
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					WHERE (p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales') OR
					(p.status='Close' AND c.id_sales='$s->id_sales' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14'))
					GROUP BY l.kat_mnl,l.nm_produk_mnl,l.uk_box_mnl,l.uk_sheet_mnl,l.flute_mnl,l.id_mnl");
					$sStok = 0;
					if($produk->num_rows() != 0){
						foreach($produk->result() as $pS){
							$qq3 = $this->db->query("SELECT*FROM m_gudang_v3 g WHERE g.id_pelanggan='0' AND g.id_produk='$pS->id_mnl' AND g.stat_s='On' ORDER BY g.tgl DESC, g.id DESC LIMIT 1");
							($qq3->num_rows() == 0) ? $sStok += 0 : $sStok += $qq3->row('stok_akhir');
						}
					}
					($sStok == 0) ? $iStok77 = '-' : $iStok77 = number_format($sStok,0,',','.');
					$allSTOK += $sStok;

					$sl0++;
					$sIds = 'ss'.$sl0.'-'.$s->id_sales;
					$html .= '<tr class="tr0">
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px">
							<input type="hidden" id="ts11" value="">
							<button class="btn btn-xs ab11 b11-'.$sIds.' btn-success" style="padding:1px 5px" onclick="btnPiuSales2('."'".$sIds."'".')">
								<i style="font-size:8px" class="fas af11 f11-'.$sIds.' fa-plus"></i>
							</button>&nbsp
							'.$s->nm_sales.'
						</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$iStok77.'</td>
					</tr>';

					if($produk->num_rows() != 0){
						// TITLE
						$html .= '<tr class="tr11 t11'.$sIds.'" style="display:none">
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">ITEM</td>
							<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
						</tr>';

						$ss0 = rand(0,100);
						foreach($produk->result() as $p){
							$ss0++;
							(strlen($p->nm_produk_mnl) >= 35) ? $dv1 = '<div style="width:300px;white-space:normal">' : $dv1 = '';
							(strlen($p->nm_produk_mnl) >= 35) ? $dv2 = '</div>' : $dv2 = '';
							($p->kat_mnl == 'K_BOX') ? $txtKET = '' : $txtKET = '[SHEET] ';

							// STOK
							$qq3 = $this->db->query("SELECT*FROM m_gudang_v3 g WHERE g.id_pelanggan='0' AND g.id_produk='$p->id_mnl' AND g.stat_s='On' ORDER BY g.tgl DESC, g.id DESC LIMIT 1");
							($qq3->num_rows() == 0) ? $iStok = '-' : $iStok = number_format($qq3->row('stok_akhir'),0,',','.');

							// JIKA DATA STOK LEBIH BANYAK DARI OS
							if($qq3->num_rows() > 0){
								$btnDtlGDCor = ' <button type="button" class="btn btn-sm" style="padding:0" onclick="rincianGDCor('."'".$p->id_mnl."'".', '."'G'".')"><i class="fas fa-info-circle" style="color:#0d6efd"></i></button>';
							}else{
								$btnDtlGDCor = '';
							}

							$lIdl = 'mnl'.$sl0.$ss0.'-'.$p->id_mnl;
							$html .= '<tr class="tr11 t11'.$sIds.'" style="vertical-align:top;display:none">
								<td style="background:#ddd;font-weight:bold;border:1px solid #aaa;padding:5px 5px 5px 15px">
									<input type="hidden" id="ts22" value="">
									<div style="display:flex">
										<div style="padding-right:5px">
											<button class="btn btn-xs ab22 b22-'.$lIdl.' btn-info" style="padding:1px 5px" onclick="btnPiuCustomer2('."'".$lIdl."'".')">
												<i style="font-size:8px" class="fas af22 f22-'.$lIdl.' fa-plus"></i>
											</button>
										</div>
										'.$dv1.$txtKET.$p->nm_produk_mnl.$dv2.'
									</div>
								</td>
								<td style="background:#ddd;border:1px solid #aaa;padding:5px;text-align:right">'.$iStok.$btnDtlGDCor.'</td>
							</tr>';

							// TAMPILKAN DATA CUSTOMER
							$gCust = $this->db->query("SELECT l.id_mnl,c.* FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_produk_mnl l ON i.id_mnl=l.id_mnl
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							WHERE (p.status='Approve' AND p.status_kiriman='Open' AND l.id_mnl='$p->id_mnl' AND c.id_sales='$p->id_sales') OR
							(p.status='Close' AND l.id_mnl='$p->id_mnl' AND c.id_sales='$p->id_sales' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14'))
							GROUP BY c.nm_pelanggan,c.attn,p.id_pelanggan");
							$pp0 = rand(0,100);
							foreach($gCust->result() as $c){
								$pp0++;
								($c->attn == "-" || $c->attn == "") ? $atZ = '' : $atZ = '<div style="padding-left:22px">'.$c->attn.'</div>';
								$pIdp = 'cst'.$sl0.$ss0.$pp0.'-'.$c->id_mnl.'-'.'-'.$c->id_pelanggan;
								$html .= '<tr class="tr22 c22'.$lIdl.'" style="vertical-align:top;display:none">
									<td style="border:1px solid #aaa;padding:5px 5px 5px 25px">
										<input type="hidden" id="ts33" value="">
										<button class="btn btn-xs ab33 b33-'.$pIdp.' btn-info" style="padding:1px 5px" onclick="btnPiuProduk2('."'".$pIdp."'".')">
											<i style="font-size:8px" class="fas af33 f33-'.$pIdp.' fa-plus"></i>
										</button>
										'.$c->nm_pelanggan.$atZ.'
									</td>
									<td style="border:1px solid #aaa;padding:5px"></td>
								</tr>';

								// TAMPIL DATA NO. PO
								$noPO = $this->db->query("SELECT i.id_produk,p.id AS id_po,d.qty,d.bb,DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_po,p.* FROM trs_po p
								INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
								INNER JOIN m_produk i ON d.id_produk=i.id_produk
								INNER JOIN m_produk_mnl l ON i.id_mnl=l.id_mnl
								INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
								WHERE (p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$c->id_sales' AND p.id_pelanggan='$c->id_pelanggan' AND l.id_mnl='$c->id_mnl') OR
								(p.status='Close' AND c.id_sales='$c->id_sales' AND p.id_pelanggan='$c->id_pelanggan' AND l.id_mnl='$c->id_mnl' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14'))
								GROUP BY p.tgl_po,p.kode_po");
								if($noPO->num_rows() != 0){
									$l = 0;
									foreach($noPO->result() as $n){
										$l++;
										// TIMER EXPIRED PO
										if($n->expired_po != null && $n->status_app3 == 'Y'){
											$dExp = date('Y-m-d', strtotime('+'.$n->expired_po.' days', strtotime(substr($n->time_app3,0,10))));
											$dExpDiff = strtotime($dExp) - strtotime(date('Y-m-d'));
											$dExpHari = floor($dExpDiff/60/60/24);
											($dExpHari == 0) ? $dxDays = '' : $dxDays = ' '.$dExpHari.' HARI';
											($dExpHari <= 0) ? $dXWaktu = 'BESOK EXPIRED' : $dXWaktu = '-'.$dxDays;
											if($n->exp_po < 0){
												$txtExp = str_replace('-','+',$n->exp_po);
												$expPO = '<span class="bg-danger" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$txtExp.' EXPIRED</span>';
											}else{
												($dExpHari <= 7) ? $tct = 'warning' : $tct = 'secondary';
												$expPO = '<span class="bg-'.$tct.'" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$dXWaktu.'</span>';
											}
										}else{
											$expPO = '';
										}

										$html .= '<tr class="tr33 n33'.$pIdp.'" style="display:none">
											<td style="background:#eee;border:1px solid #aaa;padding:5px 5px 5px 35px">
												<b>'.$l.'.</b> '.$n->kode_po.' <span class="bg-primary" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.substr($n->time_app3,0,10).'</span> '.$expPO.'
											</td>
											<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right"></td>
										</tr>';
									}
								}
							}
						}
					}
				}
				// total
				if($sales->num_rows() > 1){
					$html .= '<tr>
						<td style="background:#ccc;padding:5px;border:1px solid #aaa"></td>
						<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($allSTOK,0,',','.').'</td>
					</tr>';
				}

			$html .= '</table>';
		}

		echo json_encode(array(
			'html' => $html,
		));
	}

	function lapOSperSales()
	{
		$id_sales = $this->session->userdata('id_sales');
		($id_sales == '' || $id_sales == null) ? $wIdSls = "" : $wIdSls = "AND s.id_sales='$id_sales'";
		// ($id_sales == '' || $id_sales == null) ? $wIdSls = "AND s.id_sales='3'" : $wIdSls = "AND s.id_sales='$id_sales'";
		$html = '';

		$dateNOW = date('Y-m-d');
		$updateStokGlobal = $this->db->query("SELECT r.stat_s FROM m_gudang_v3 r
		INNER JOIN m_produk i ON r.id_produk=i.id_produk
		WHERE i.id_mnl IS NOT NULL AND r.stat_s='On' AND r.tgl < '$dateNOW'
		GROUP BY r.stat_s;");
		if($updateStokGlobal->num_rows() != 0){
			$this->db->query("UPDATE m_gudang_v3 r 
			INNER JOIN m_produk i ON r.id_produk=i.id_produk
			SET r.stat_s='Off'
			WHERE i.id_mnl IS NOT NULL AND r.stat_s='On' AND r.tgl < '$dateNOW'");
		}

		$sales = $this->db->query("SELECT s.nm_sales,s.id_sales FROM trs_po p
		INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
		INNER JOIN m_sales s ON c.id_sales=s.id_sales
		WHERE p.status='Approve' AND p.status_kiriman='Open' $wIdSls
		GROUP BY s.nm_sales,s.id_sales
		UNION
		SELECT s.nm_sales,s.id_sales FROM trs_po p
		INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
		INNER JOIN m_sales s ON c.id_sales=s.id_sales
		WHERE p.status='Close' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14') $wIdSls
		GROUP BY s.nm_sales,s.id_sales");

		if($sales->num_rows() != 0){
			$html .= '<table style="color:#000;border-collapse: collapse">';
				$html .= '<tr>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold" colspan="5">SALES / CUSTOMER / ITEM / NO.PO</td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">OS <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">OS <span style="font-size:13px;font-style:italic">(kg)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">OS Unplanned <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">OS Unplanned <span style="font-size:13px;font-style:italic">(kg)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Unplanned <span style="font-size:13px;font-style:italic">(%)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
					<td style="background:#ccc;padding:5px 10px;border:1px solid #aaa;font-weight:bold;text-align:center">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
				</tr>';
				$sumTot = 0;
				$sumJet = 0;
				$allSTOK = 0;
				$allSTOKBB = 0;
				$sumTotUnp = 0;
				$sumJetUnp = 0;
				$allDefPCS = 0;
				$allDefBB = 0;

				// TAMPIL DATA SALES
				foreach($sales->result() as $s){
					// PENGIRIMAN PER SALES
					$zItem = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_sls
					,d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po
					,(SELECT sum(s2.qty_plan) FROM trs_dev_sys s2 WHERE s2.id_po_header=d.id AND s2.id_produk=d.id_produk AND s2.id_pelanggan=p.id_pelanggan AND s2.timb_tgl IS NULL AND s2.timb_tgl IS NULL
					AND (DATEDIFF(s2.eta, CURDATE()) IN ('-2', '-1') OR DATEDIFF(s2.eta, CURDATE()) >= '0')) AS qty_plan FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_produk i ON d.id_produk=i.id_produk
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
					LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND s.id_sales='$s->id_sales'
					GROUP BY d.id_produk,p.kode_po
					UNION
					SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_sls
					,d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,NULL AS qty_plan FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_produk i ON d.id_produk=i.id_produk
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
					LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
					WHERE p.status='Close' AND s.id_sales='$s->id_sales' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
					GROUP BY d.id_produk,p.kode_po");
					$sumSales = 0;
					$sumBBSales = 0;
					$sumSalesUnp = 0;
					$sumBBSalesUnp = 0;
					$sumTDefSales = 0;
					$sumTDefSalesbb = 0;
					foreach($zItem->result() as $zi){
						if($zi->exp_sls >= 0){
							$zKirim = ($zi->tot_muat == null) ? 0 : $zi->tot_muat;
							$zRetur = ($zi->retur == null) ? 0 : $zi->retur;
							$zPengiriman = $zi->qty - ($zKirim - $zRetur);
							$sumSales += ($zPengiriman <= 0) ? 0 : $zPengiriman;
							$sumBBSales += ($zPengiriman <= 0) ? 0 : round($zPengiriman * $zi->bb);
							// sys
							($zi->qty_plan == null) ? $qtySPLAN = 0 : $qtySPLAN = $zi->qty_plan;
							if($qtySPLAN <= $zPengiriman){
								$sumSalesUnp += $zPengiriman - $qtySPLAN;
								$sumBBSalesUnp += round(($zPengiriman - $qtySPLAN) * $zi->bb);
							}
						}else{
							$zPengiriman = 0;
						}

						// DEFISIT
						$DefSales = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
						(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
						s.* FROM trs_dev_sys s
						INNER JOIN trs_po_detail d ON s.id_po_header=d.id
						WHERE d.kode_po='$zi->kode_po' AND s.id_pelanggan='$zi->id_pelanggan' AND s.id_produk='$zi->id_produk'
						AND NOT EXISTS (
						SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
						)
						GROUP BY s.id_dev");
						$sumDefSales = 0;
						$sumDefSalesbb = 0;
						if($DefSales->num_rows() != 0 && $zPengiriman > 0){
							foreach($DefSales->result() as $dfS){
								if($dfS->kiriman != null){
									$dfSc = $dfS->qty_plan - $dfS->kiriman;
									$sumDefSales += ($dfSc <= 0) ? 0 : $dfSc;
									$sumDefSalesbb += ($dfSc <= 0) ? 0 : round($dfSc * $dfS->bb);
								}
							}
						}
						if($zPengiriman > $sumDefSales){
							$sumTDefSales += $sumDefSales;
							$sumTDefSalesbb += $sumDefSalesbb;
						}else{
							$sumTDefSales += ($zPengiriman <= 0) ? 0 : $zPengiriman;
							$sumTDefSalesbb += ($zPengiriman <= 0) ? 0 : round($zPengiriman * $zi->bb);
						}
					}
					// %%
					($sumSales > 0) ? $pSOSSysSls = round(($sumSalesUnp / $sumSales) * 100,2) : $pSOSSysSls = 0;

					// CEK STOK GUDANG PER SALES
					$qq1 = $this->db->query("SELECT SUM(g.stok_akhir) AS stok_akhir FROM m_gudang_v3 g
					INNER JOIN m_pelanggan c ON g.id_pelanggan=c.id_pelanggan
					INNER JOIN (
						SELECT id_produk, id_pelanggan, MAX(tgl) AS max_tgl, MAX(id) AS max_id FROM m_gudang_v3 WHERE stat_s='On'
						GROUP BY id_produk
					) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
					WHERE c.id_sales='$s->id_sales' AND g.stat_s='On'
					GROUP BY c.id_sales");
					if($qq1->num_rows() == 0){
						$sStok = '-';
						$allSTOK += 0;
					}else{
						$sStok = number_format($qq1->row()->stok_akhir,0,',','.');
						$allSTOK += ($qq1->row()->stok_akhir == null) ? 0 : $qq1->row()->stok_akhir;
					}

					// BERAT BERSIH
					$qq90 = $this->db->query("SELECT SUM(g.stok_akhir) AS stok_akhir,sub.berat_bersih FROM m_gudang_v3 g
					INNER JOIN m_pelanggan c ON g.id_pelanggan=c.id_pelanggan
					INNER JOIN (
						SELECT a.id_produk, a.id_pelanggan, i.berat_bersih, MAX(a.tgl) AS max_tgl, MAX(a.id) AS max_id FROM m_gudang_v3 a
						INNER JOIN m_produk i ON a.id_produk=i.id_produk WHERE a.stat_s='On' GROUP BY id_produk
					) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
					WHERE c.id_sales='$s->id_sales' AND g.stok_akhir!='0' AND g.stat_s='On'
					GROUP BY c.id_sales,g.id_pelanggan,g.id_produk");
					$sBStok = 0;
					foreach($qq90->result() as $b24){
						$sBStok += round($b24->stok_akhir * $b24->berat_bersih);
					}
					($sBStok == 0) ? $sBStok78 = '-' : $sBStok78 = number_format($sBStok,0,',','.');
					$allSTOKBB += $sBStok;

					// CEK SALES COUNT 7 HARI
					$sHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
					GROUP BY c.id_sales");
					// CEK SALES EXPIRED
					$sMin7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
					INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					WHERE p.status='Close' AND c.id_sales='$s->id_sales'
					AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
					GROUP BY c.id_sales");
					if($sHari7->num_rows() != 0 && $sMin7->num_rows() != 0){
						$sTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px 0 0 4px">'.$sHari7->row()->hari7.'</span><span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:0 4px 4px 0">'.$sMin7->row()->hari7.'</span>';
					}else if($sHari7->num_rows() != 0){
						$sTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$sHari7->row()->hari7.'</span>';
					}else if($sMin7->num_rows() != 0){
						$sTxt7 = ' <span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$sMin7->row()->hari7.'</span>';
					}else{
						$sTxt7 = '';
					}

					$html .= '<tr class="tr0">
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px" colspan="5">
							<input type="hidden" id="ts1" value="">
							<button class="btn btn-xs ab1 b1-'.$s->id_sales.' btn-success" style="padding:1px 5px" onclick="btnPiuSales('."'".$s->id_sales."'".')">
								<i style="font-size:8px" class="fas af1 f1-'.$s->id_sales.' fa-plus"></i>
							</button>&nbsp
							'.$s->nm_sales.$sTxt7.'
						</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$sStok.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.$sBStok78.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumSales,0,',','.').'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumBBSales,0,',','.').'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumSalesUnp,0,',','.').'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumBBSalesUnp,0,',','.').'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:center">'.$pSOSSysSls.'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumTDefSales,0,',','.').'</td>
						<td style="background:#eee;border:1px solid #aaa;font-weight:bold;padding:5px;text-align:right">'.number_format($sumTDefSalesbb,0,',','.').'</td>
					</tr>';

					// TAMPIL DATA CUSTOMER
					$cust = $this->db->query("SELECT s.id_sales,p.id_pelanggan,c.nm_pelanggan,c.attn FROM trs_po p
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$s->id_sales'
					GROUP BY c.nm_pelanggan,c.attn
					UNION
					SELECT s.id_sales,p.id_pelanggan,c.nm_pelanggan,c.attn FROM trs_po p
					INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
					INNER JOIN m_sales s ON c.id_sales=s.id_sales
					WHERE p.status='Close' AND c.id_sales='$s->id_sales' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
					GROUP BY c.nm_pelanggan,c.attn");
					if($cust->num_rows() != 0){
						foreach($cust->result() as $r){
							// PENGIRIMAN PER ITEM
							$cItem = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_cst
							,d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po
							,(SELECT sum(s2.qty_plan) FROM trs_dev_sys s2 WHERE s2.id_po_header=d.id AND s2.id_produk=d.id_produk AND s2.id_pelanggan=p.id_pelanggan AND s2.timb_tgl IS NULL AND s2.timb_tgl IS NULL
							AND (DATEDIFF(s2.eta, CURDATE()) IN ('-2', '-1') OR DATEDIFF(s2.eta, CURDATE()) >= '0')) AS qty_plan FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
							LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND s.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan'
							GROUP BY d.id_produk,p.kode_po
							UNION
							SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_cst
							,d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,NULL AS qty_plan FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
							LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
							WHERE p.status='Close' AND s.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
							GROUP BY d.id_produk,p.kode_po");
							$sumCust = 0;
							$sumBBCust = 0;
							$sumCustUnp = 0;
							$sumBBCustUnp = 0;
							$sumTDefCust = 0;
							$sumTDefCustbb = 0;
							foreach($cItem->result() as $ci){
								if($ci->exp_cst >= 0){
									$cKirim = ($ci->tot_muat == null) ? 0 : $ci->tot_muat;
									$cRetur = ($ci->retur == null) ? 0 : $ci->retur;
									$cPengiriman = $ci->qty - ($cKirim - $cRetur);
									$sumCust += ($cPengiriman <= 0) ? 0 : $cPengiriman;
									$sumBBCust += ($cPengiriman <= 0) ? 0 : round($cPengiriman * $ci->bb);
									// sys
									($ci->qty_plan == null) ? $qtyPLAN = 0 : $qtyPLAN = $ci->qty_plan;
									if($qtyPLAN <= $cPengiriman){
										$sumCustUnp += $cPengiriman - $qtyPLAN;
										$sumBBCustUnp += round(($cPengiriman - $qtyPLAN) * $ci->bb);
									}
								}else{
									$cPengiriman = 0;
								}

								// DEFISIT
								$DefCust = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
								(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
								s.* FROM trs_dev_sys s
								INNER JOIN trs_po_detail d ON s.id_po_header=d.id
								WHERE d.kode_po='$ci->kode_po' AND s.id_pelanggan='$ci->id_pelanggan' AND s.id_produk='$ci->id_produk'
								AND NOT EXISTS (
								SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
								)
								GROUP BY s.id_dev");
								$sumDefCust = 0;
								$sumDefCustbb = 0;
								if($DefCust->num_rows() != 0 && $cPengiriman > 0){
									foreach($DefCust->result() as $dfC){
										if($dfC->kiriman != null){
											$dfCc = $dfC->qty_plan - $dfC->kiriman;
											$sumDefCust += ($dfCc <= 0) ? 0 : $dfCc;
											$sumDefCustbb += ($dfCc <= 0) ? 0 : round($dfCc * $dfC->bb);
										}
									}
								}
								if($cPengiriman > $sumDefCust){
									$sumTDefCust += $sumDefCust;
									$sumTDefCustbb += $sumDefCustbb;
								}else{
									$sumTDefCust += ($cPengiriman <= 0) ? 0 : $cPengiriman;
									$sumTDefCustbb += ($cPengiriman <= 0) ? 0 : round($cPengiriman * $ci->bb);
								}
							}
							// %%
							($sumCust > 0) ? $pSOSSysCust = round(($sumCustUnp / $sumCust) * 100,2) : $pSOSSysCust = 0;

							// CEK STOK GUDANG PER CUSTOMER
							$qq2 = $this->db->query("SELECT SUM(g.stok_akhir) AS stok_akhir FROM m_gudang_v3 g
							INNER JOIN (
								SELECT id_produk, id_pelanggan, MAX(tgl) AS max_tgl, MAX(id) AS max_id FROM m_gudang_v3 WHERE stat_s='On' GROUP BY id_produk
							) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
							WHERE g.id_pelanggan='$r->id_pelanggan' AND g.stat_s='On'
							GROUP BY g.id_pelanggan");
							($qq2->num_rows() == 0) ? $cStok = '-' : $cStok = number_format($qq2->row()->stok_akhir,0,',','.');

							// BERAT BERSIH
							$qq89 = $this->db->query("SELECT SUM(g.stok_akhir) AS stok_akhir,sub.berat_bersih FROM m_gudang_v3 g
							INNER JOIN (
								SELECT a.id_produk, a.id_pelanggan, i.berat_bersih, MAX(a.tgl) AS max_tgl, MAX(a.id) AS max_id FROM m_gudang_v3 a
								INNER JOIN m_produk i ON a.id_produk=i.id_produk WHERE a.stat_s='On' GROUP BY id_produk
							) sub ON g.id_produk=sub.id_produk AND g.id_pelanggan=sub.id_pelanggan AND g.tgl=sub.max_tgl AND g.id=sub.max_id
							WHERE g.id_pelanggan='$r->id_pelanggan' AND g.stok_akhir!='0' AND g.stat_s='On'
							GROUP BY g.id_pelanggan,g.id_produk");
							$cBStok = 0;
							foreach($qq89->result() as $b1){
								$cBStok += round($b1->stok_akhir * $b1->berat_bersih);
							}
							($cBStok == 0) ? $cBStok9 = '-' : $cBStok9 = number_format($cBStok,0,',','.');

							// CEK CUSTOMER COUNT 7 HARI 
							$cHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan'
							AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
							GROUP BY p.id_pelanggan");
							// CEK CUSTOMER EXPIRED
							$cMin7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							WHERE p.status='Close' AND c.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan'
							AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
							GROUP BY p.id_pelanggan");
							if($cHari7->num_rows() != 0 && $cMin7->num_rows() != 0){
								$cTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px 0 0 4px">'.$cHari7->row()->hari7.'</span><span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:0 4px 4px 0">'.$cMin7->row()->hari7.'</span>';
							}else if($cHari7->num_rows() != 0){
								$cTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$cHari7->row()->hari7.'</span>';
							}else if($cMin7->num_rows() != 0){
								$cTxt7 = ' <span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$cMin7->row()->hari7.'</span>';
							}else{
								$cTxt7 = '';
							}
							($r->attn == "-" || $r->attn == "") ? $atZ = '' : $atZ = '<div style="padding-left:25px">'.$r->attn.'</div>';

							// TAMPIL DATA PER ITEM
							$produk = $this->db->query("SELECT s.id_sales,p.id_pelanggan,i.* FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan'
							GROUP BY i.kategori,i.nm_produk,i.ukuran,i.ukuran_sheet,i.flute,i.id_produk
							UNION
							SELECT s.id_sales,p.id_pelanggan,i.* FROM trs_po p
							INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
							INNER JOIN m_produk i ON d.id_produk=i.id_produk
							INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
							INNER JOIN m_sales s ON c.id_sales=s.id_sales
							WHERE p.status='Close' AND c.id_sales='$r->id_sales' AND p.id_pelanggan='$r->id_pelanggan' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
							GROUP BY i.kategori,i.nm_produk,i.ukuran,i.ukuran_sheet,i.flute,i.id_produk");
							// JIKA DATA STOK LEBIH BANYAK DARI OS
							if($qq2->num_rows() > 0){
								$btnDtlGDCor = ' <button type="button" class="btn btn-sm" style="padding:0" onclick="rincianGDCor('."'".$r->id_pelanggan."'".', '."'C'".')"><i class="fas fa-info-circle" style="color:#0d6efd"></i></button>';
							}else{
								$btnDtlGDCor = '';
							}

							$html .= '<tr class="tr1 t'.$r->id_sales.'" style="display:none">
								<td style="background:#ddd;border:1px solid #aaa;font-weight:bold;padding:5px 5px 5px 15px" colspan="5">
									<input type="hidden" id="ts2" value="">
									<button class="btn btn-xs ab2 b2-'.$r->id_pelanggan.' btn-info" style="padding:1px 5px" onclick="btnPiuCustomer('."'".$r->id_pelanggan."'".')">
										<i style="font-size:8px" class="fas af2 f2-'.$r->id_pelanggan.' fa-plus"></i>
									</button>&nbsp
									'.$r->nm_pelanggan.$cTxt7.$atZ.'
								</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.$cStok.$btnDtlGDCor.'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.$cBStok9.'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumCust,0,',','.').'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumBBCust,0,',','.').'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumCustUnp,0,',','.').'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumBBCustUnp,0,',','.').'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:center">'.$pSOSSysCust.'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumTDefCust,0,',','.').'</td>
								<td style="background:#ddd;border:1px solid #aaa;vertical-align:top;font-weight:bold;padding:5px;text-align:right">'.number_format($sumTDefCustbb,0,',','.').'</td>
							</tr>';
							// TITLE
							$html .= '<tr class="tr2 c'.$r->id_pelanggan.'" style="display:none">
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">ITEM</td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">UKURAN</td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">SUBSTANCE</td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px 15px">F</td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">BB</td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(pcs)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">STOK <span style="font-size:13px;font-style:italic">(kg)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">OS <span style="font-size:13px;font-style:italic">(pcs)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">OS <span style="font-size:13px;font-style:italic">(kg)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">OS Unplaned <span style="font-size:13px;font-style:italic">(pcs)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">OS Unplaned <span style="font-size:13px;font-style:italic">(kg)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Unplanned <span style="font-size:13px;font-style:italic">(%)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(pcs)</span></td>
								<td style="background:#333;color:#fff;font-weight:bold;border:1px solid #666;text-align:center;padding:5px">Defisit <span style="font-size:13px;font-style:italic">(kg)</span></td>
							</tr>';

							if($produk->num_rows() != 0){
								foreach($produk->result() as $p){
									// PENGIRIMAN PER ITEM
									$kItem = $this->db->query("SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
									d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po
									,(SELECT sum(s2.qty_plan) FROM trs_dev_sys s2 WHERE s2.id_po_header=d.id AND s2.id_produk=d.id_produk AND s2.id_pelanggan=p.id_pelanggan AND s2.timb_tgl IS NULL AND s2.timb_tgl IS NULL
									AND (DATEDIFF(s2.eta, CURDATE()) IN ('-2', '-1') OR DATEDIFF(s2.eta, CURDATE()) >= '0')) AS qty_plan FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
									LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND s.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND d.id_produk='$p->id_produk'
									GROUP BY d.id_produk,p.kode_po
									UNION
									SELECT DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_kk,
									d.qty,SUM(r.qty_muat) AS tot_muat,SUM(t.rtr_jumlah) AS retur,d.bb,s.id_sales,p.id_pelanggan,i.id_produk,p.id,p.tgl_po,p.kode_po,NULL AS qty_plan FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									LEFT JOIN m_rencana_kirim r ON p.kode_po=r.rk_kode_po AND p.id_pelanggan=r.id_pelanggan AND d.id_produk=r.id_produk
									LEFT JOIN m_rencana_kirim_retur t ON t.rtr_tgl=r.rk_tgl AND t.rtr_id_pelanggan=r.id_pelanggan AND t.rtr_id_produk=r.id_produk AND t.rtr_kode_po=r.rk_kode_po AND t.rtr_urut=r.rk_urut
									WHERE p.status='Close' AND s.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND d.id_produk='$p->id_produk' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
									GROUP BY d.id_produk,p.kode_po");
									$sumItem = 0;
									$sumBBItem = 0;
									$sumItemUnp = 0;
									$sumBBItemUnp = 0;
									$sumTDefItem = 0;
									$sumTDefItembb = 0;
									foreach($kItem->result() as $ki){
										if($ki->exp_kk >= 0){
											$iKirim = ($ki->tot_muat == null) ? 0 : $ki->tot_muat;
											$iRetur = ($ki->retur == null) ? 0 : $ki->retur;
											$iPengiriman = $ki->qty - ($iKirim - $iRetur);
											$sumItem += ($iPengiriman <= 0) ? 0 : $iPengiriman;
											$sumBBItem += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $ki->bb);
											// sys
											($ki->qty_plan == null) ? $iqtyPLAN = 0 : $iqtyPLAN = $ki->qty_plan;
											if($iqtyPLAN <= $iPengiriman){
												$sumItemUnp += $iPengiriman - $iqtyPLAN;
												$sumBBItemUnp += round(($iPengiriman - $iqtyPLAN) * $ki->bb);
											}
										}else{
											$iPengiriman = 0;
										}

										// DEFISIT
										$DefItem = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
										(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
										s.* FROM trs_dev_sys s
										INNER JOIN trs_po_detail d ON s.id_po_header=d.id
										WHERE d.kode_po='$ki->kode_po' AND s.id_pelanggan='$ki->id_pelanggan' AND s.id_produk='$ki->id_produk'
										AND NOT EXISTS (
										SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
										)
										GROUP BY s.id_dev");
										$sumDefItem = 0;
										$sumDefItembb = 0;
										if($DefItem->num_rows() != 0 && $iPengiriman > 0){
											foreach($DefItem->result() as $dfp){
												if($dfp->kiriman != null){
													$dfpc = $dfp->qty_plan - $dfp->kiriman;
													$sumDefItem += ($dfpc <= 0) ? 0 : $dfpc;
													$sumDefItembb += ($dfpc <= 0) ? 0 : round($dfpc * $dfp->bb);
												}
											}
										}
										// DEFISIT
										if($iPengiriman > $sumDefItem){
											$sumTDefItem += $sumDefItem;
											$sumTDefItembb += $sumDefItembb;
										}else{
											$sumTDefItem += ($iPengiriman <= 0) ? 0 : $iPengiriman;
											$sumTDefItembb += ($iPengiriman <= 0) ? 0 : round($iPengiriman * $ki->bb);
										}
									}
									// %%
									($sumItem > 0) ? $pSOSSysI = round(($sumItemUnp / $sumItem) * 100,2) : $pSOSSysI = 0;

									// CEK STOK GUDANG PER ITEM
									$qq3 = $this->db->query("SELECT*FROM m_gudang_v3 g WHERE g.id_pelanggan='$p->id_pelanggan' AND g.id_produk='$p->id_produk' AND g.stat_s='On' ORDER BY g.tgl DESC, g.id DESC LIMIT 1");
									($qq3->num_rows() == 0) ? $iStok = '-' : $iStok = number_format($qq3->row('stok_akhir'),0,',','.');
									($qq3->num_rows() == 0) ? $bStok = '-' : $bStok = number_format($qq3->row('stok_akhir') * $p->berat_bersih,0,',','.');

									// CEK PER ITEM COUNT 7 HARI
									$iHari7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' and d.id_produk='$p->id_produk'
									AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('0', '1', '2', '3', '4', '5', '6', '7')
									GROUP BY d.id_produk");

									// CEK PER ITEM EXPIRED
									$iMin7 = $this->db->query("SELECT count(p.kode_po) as hari7 FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									WHERE p.status='Close' AND c.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' and d.id_produk='$p->id_produk'
									AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
									GROUP BY d.id_produk");
									if($iHari7->num_rows() != 0 && $iMin7->num_rows() != 0){
										$iTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px 0 0 4px">'.$iHari7->row()->hari7.'</span><span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:0 4px 4px 0">'.$iMin7->row()->hari7.'</span>';
									}else if($iHari7->num_rows() != 0){
										$iTxt7 = ' <span class="bg-warning" style="vertical-align:top;color:#000 !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$iHari7->row()->hari7.'</span>';
									}else if($iMin7->num_rows() != 0){
										$iTxt7 = ' <span class="bg-danger" style="vertical-align:top;color:#fff !important;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$iMin7->row()->hari7.'</span>';
									}else{
										$iTxt7 = '';
									}

									(strlen($p->nm_produk) >= 35) ? $dv1 = '<div style="width:300px;white-space:normal">' : $dv1 = '';
									(strlen($p->nm_produk) >= 35) ? $dv2 = '</div>' : $dv2 = '';
									($p->kategori == 'K_BOX') ? $ukuran = $p->ukuran : $ukuran = $p->ukuran_sheet;
									($p->kategori == 'K_BOX') ? $txtKET = '' : $txtKET = '[SHEET] ';
									$html .= '<tr class="tr2 c'.$p->id_pelanggan.'" style="vertical-align:top;display:none">
										<td style="border:1px solid #aaa;padding:5px 5px 5px 25px">
											<input type="hidden" id="ts3" value="">
											<div style="display:flex">
												<div style="padding-right:5px">
													<button class="btn btn-xs ab3 b3-'.$p->id_produk.' btn-info" style="padding:1px 5px" onclick="btnPiuProduk('."'".$p->id_produk."'".')">
														<i style="font-size:8px" class="fas af3 f3-'.$p->id_produk.' fa-plus"></i>
													</button>
												</div>
												'.$dv1.$txtKET.$p->nm_produk.'&nbsp<div style="display:inline-block">'.$iTxt7.'</div>'.$dv2.'
											</div>
										</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:center">'.strtolower($ukuran).'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$this->m_fungsi->kualitas($p->kualitas, $p->flute).'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$p->flute.'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$p->berat_bersih.'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$iStok.'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.$bStok.'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumItem,0,',','.').'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumBBItem,0,',','.').'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumItemUnp,0,',','.').'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumBBItemUnp,0,',','.').'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:center">'.$pSOSSysI.'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumTDefItem,0,',','.').'</td>
										<td style="border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumTDefItembb,0,',','.').'</td>
									</tr>';

									// TAMPIL DATA NO. PO
									$noPO = $this->db->query("SELECT s.id_sales,i.id_produk,p.id AS id_po,d.qty,d.bb,DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_po,p.* FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									WHERE p.status='Approve' AND p.status_kiriman='Open' AND c.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND i.id_produk='$p->id_produk'
									GROUP BY p.tgl_po,p.kode_po
									UNION
									SELECT s.id_sales,i.id_produk,p.id AS id_po,d.qty,d.bb,DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) AS exp_po,p.* FROM trs_po p
									INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
									INNER JOIN m_produk i ON d.id_produk=i.id_produk
									INNER JOIN m_pelanggan c ON p.id_pelanggan=c.id_pelanggan
									INNER JOIN m_sales s ON c.id_sales=s.id_sales
									WHERE p.status='Close' AND c.id_sales='$p->id_sales' AND p.id_pelanggan='$p->id_pelanggan' AND i.id_produk='$p->id_produk' AND DATEDIFF(SUBSTRING(DATE_ADD(p.time_app3, INTERVAL p.expired_po DAY), 1, 10), CURDATE()) IN ('-1', '-2', '-3', '-4', '-5', '-6', '-7', '-8', '-9', '-10', '-11', '-12', '-13', '-14')
									GROUP BY p.tgl_po,p.kode_po");
									if($noPO->num_rows() != 0){
										$l = 0;
										foreach($noPO->result() as $n){
											$l++;
											// PENGIRIMAN PER PO
											$kirim = $this->m_fungsi->kiriman($n->kode_po, $n->id_produk, $n->qty);
											$sisa = $kirim["sisa2"];
											$bb = round($kirim["sisa2"] * $n->bb);
											// TIMER EXPIRED PO
											if($n->expired_po != null && $n->status_app3 == 'Y'){
												$dExp = date('Y-m-d', strtotime('+'.$n->expired_po.' days', strtotime(substr($n->time_app3,0,10))));
												$dExpDiff = strtotime($dExp) - strtotime(date('Y-m-d'));
												$dExpHari = floor($dExpDiff/60/60/24);
												($dExpHari == 0) ? $dxDays = '' : $dxDays = ' '.$dExpHari.' HARI';
												($dExpHari <= 0) ? $dXWaktu = 'BESOK EXPIRED' : $dXWaktu = '-'.$dxDays;
												if($n->exp_po < 0){
													$txtExp = str_replace('-','+',$n->exp_po);
													$expPO = '<span class="bg-danger" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$txtExp.' EXPIRED</span>';
													$OSSys = 0; $OSSysKG = 0; $pSOSSys = 0; $txtSisa = 0; $txtBB = 0;
												}else{
													// if($n->exp_po < 0){
													// 	$txtExp = str_replace('-','+',$n->exp_po);
													// 	$expPO = '<span class="bg-danger" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$txtExp.' EXPIRED</span>';
													// }else{
													// 	($dExpHari <= 7) ? $tct = 'warning' : $tct = 'secondary';
													// 	$expPO = '<span class="bg-'.$tct.'" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$dXWaktu.'</span>';
													// }
													($dExpHari <= 7) ? $tct = 'warning' : $tct = 'secondary';
													$expPO = '<span class="bg-'.$tct.'" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.$dXWaktu.'</span>';
													($sisa <= 0) ? $txtSisa = str_replace('-','+',number_format($sisa,0,',','.')) : $txtSisa = number_format($sisa,0,',','.');
													($sisa <= 0) ? $txtBB = 0 : $txtBB = number_format($bb,0,',','.');
													($sisa <= 0) ? $intSisa = 0 : $intSisa = $sisa;
													// GET SYS
													$sYs = $this->db->query("SELECT sum(qty_plan) AS sumQTY FROM trs_dev_sys s
													INNER JOIN trs_po_detail d ON s.id_po_header=d.id
													WHERE d.status='Approve' AND s.timb_tgl IS NULL AND s.timb_tgl IS NULL AND s.id_pelanggan='$n->id_pelanggan' AND s.id_produk='$n->id_produk' AND d.kode_po='$n->kode_po'
													AND (DATEDIFF(s.eta, CURDATE()) IN ('-2', '-1') OR DATEDIFF(s.eta, CURDATE()) >= '0')")->row();
													($sYs->sumQTY == null) ? $sysSumQTY = 0 : $sysSumQTY = $sYs->sumQTY;
													$OS_sys = $intSisa - $sysSumQTY;
													($OS_sys <= 0) ? $OSSys = 0 : $OSSys = $OS_sys;
													($OS_sys <= 0) ? $OSSysKG = 0 : $OSSysKG = number_format(round($OSSys * $n->bb),0,',','.');
													// %%
													if($OS_sys <= 0){
														$pSOSSys = 0;
													}else{
														($intSisa > 0) ? $pSOSSys = round(($OSSys / $intSisa) * 100,2) : $pSOSSys = 0;
													}
												}
											}else{
												$expPO = ''; $OSSys = 0; $OSSysKG = 0; $pSOSSys = 0; $txtSisa = 0; $txtBB = 0;
											}

											// DEFISIT
											$DefNOPO = $this->db->query("SELECT d.kode_po,d.bb,s.id_dev2,
											(SELECT r.qty_muat FROM m_rencana_kirim r WHERE r.id_pl_box IS NOT NULL AND s.timb_tgl=r.rk_tgl AND s.timb_urut=r.rk_urut AND s.id_dev=r.dev_id) AS kiriman,
											s.* FROM trs_dev_sys s
											INNER JOIN trs_po_detail d ON s.id_po_header=d.id
											WHERE d.kode_po='$n->kode_po' AND s.id_pelanggan='$n->id_pelanggan' AND s.id_produk='$n->id_produk'
											AND NOT EXISTS (
											SELECT*FROM trs_dev_sys z WHERE s.id_dev=z.id_dev2
											)
											GROUP BY s.id_dev");
											// $htmlDefNOPO = '';
											$sumDefNOPO = 0;
											$sumDefNOPObb = 0;
											if($DefNOPO->num_rows() != 0 && $OSSys > 0){
												foreach($DefNOPO->result() as $dfi){
													if($dfi->kiriman != null){
														$df2Is = $dfi->qty_plan - $dfi->kiriman;
														$sumDefNOPO += ($df2Is <= 0) ? 0 : $df2Is;
														$sumDefNOPObb += ($df2Is <= 0) ? 0 : round($df2Is * $dfi->bb);
													}
												}
											}
											if($OSSys > $sumDefNOPO){
												$sumTDefNOPO = $sumDefNOPO;
												$sumTDefNOPObb = number_format($sumDefNOPObb,0,',','.');
											}else{
												$sumTDefNOPO = $OSSys;
												$sumTDefNOPObb = $OSSysKG;
											}

											$html .= '<tr class="tr3 n'.$n->id_produk.'" style="display:none">
												<td style="background:#eee;border:1px solid #aaa;padding:5px 5px 5px 35px" colspan="7">
													<b>'.$l.'.</b> '.$n->kode_po.' <span class="bg-primary" style="vertical-align:top;font-weight:bold;padding:2px 4px;font-size:12px;border-radius:4px">'.substr($n->time_app3,0,10).'</span> '.$expPO.'
												</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.$txtSisa.'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.$txtBB.'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.number_format($OSSys,0,',','.').'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.$OSSysKG.'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:center">'.$pSOSSys.'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.number_format($sumTDefNOPO,0,',','.').'</td>
												<td style="background:#eee;border:1px solid #aaa;padding:5px;text-align:right">'.$sumTDefNOPObb.'</td>
											</tr>';
										}
									}
								}
							}
						}
					}
					$sumJet += $sumSales;
					$sumTot += $sumBBSales;
					$sumTotUnp += $sumSalesUnp;
					$sumJetUnp += $sumBBSalesUnp;
					$allDefPCS += $sumTDefSales;
					$allDefBB += $sumTDefSalesbb;
				}
				// TOTAL
				// %%
				($sumJet > 0) ? $sumPersen = round(($sumTotUnp / $sumJet) * 100,2) : $sumPersen = 0;
				$html .= '<tr>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa" colspan="5"></td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($allSTOK, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($allSTOKBB, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($sumJet, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($sumTot, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($sumTotUnp, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($sumJetUnp, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:center">'.$sumPersen.'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($allDefPCS, 0, ',', '.').'</td>
					<td style="background:#ccc;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($allDefBB, 0, ',', '.').'</td>
				</tr>';
			$html .= '</table>';
		}

		echo json_encode(array(
			'html' => $html,
		));
	}

	function rincianGDCor()
	{
		$id_pelanggan = $_POST["id_pelanggan"];
		$opsi = $_POST["opsi"];
		$html = '';

		$html .= '<table class="table table-bordered table-striped" style="margin:0;border:0;color:#000">
			<tr>
				<th style="text-align:center;padding:6px">#</th>
				<th style="text-align:center;padding:6px">ITEM</th>
				<th style="text-align:center;padding:6px">TANGGAL</th>
				<th style="text-align:center;padding:6px">LAST UPDATE</th>
				<th style="text-align:center;padding:6px">UKURAN</th>
				<th style="text-align:center;padding:6px">FLUTE</th>
				<th style="text-align:center;padding:6px">SUBSTANCE</th>
				<th style="text-align:center;padding:6px">SALDO AWAL</th>
				<th style="text-align:center;padding:6px 30px">IN</th>
				<th style="text-align:center;padding:6px">RETUR IN</th>
				<th style="text-align:center;padding:6px 23px">OUT</th>
				<th style="text-align:center;padding:6px">RETUR OUT</th>
				<th style="text-align:center;padding:6px">STOK AKHIR</th>
				<th style="text-align:center;padding:6px">TONASE</th>
				<th style="text-align:center;padding:6px 20px">KETERANGAN</th>
			</tr>';

			if($opsi == 'G'){
				$gudang = $this->db->query("SELECT g.*,
					i.kat_mnl AS kategori,
					i.uk_box_mnl AS ukuran,
					i.uk_sheet_mnl AS ukuran_sheet,
					i.nm_produk_mnl AS nm_produk,
					i.id_mnl AS id_produk,
					i.flute_mnl AS flute,
					CAST('0' AS UNSIGNED) AS berat_bersih
				FROM m_gudang_v3 g
				INNER JOIN m_produk_mnl i ON g.id_produk=i.id_mnl
				WHERE g.id_pelanggan='0' AND g.id_produk='$id_pelanggan' AND g.stat_s='On'
				GROUP BY g.id_pelanggan,g.id_produk
				ORDER BY i.kat_mnl,i.nm_produk_mnl");
			}else{
				$gudang = $this->db->query("SELECT*FROM m_gudang_v3 g
				INNER JOIN m_produk p ON g.id_produk=p.id_produk AND g.id_pelanggan=p.no_customer
				WHERE g.id_pelanggan='$id_pelanggan' AND g.stat_s='On'
				GROUP BY g.id_pelanggan,g.id_produk
				ORDER BY p.kategori,p.nm_produk");
			}

			$i = 0;
			$sumStokAkhir = 0;
			$sumTonase = 0;
			foreach($gudang->result() as $r){
				$i++;
				($r->kategori == 'K_BOX') ? $kat = '' : $kat = '[SHEET] ';
				($r->kategori == 'K_BOX') ? $uk = $r->ukuran : $uk = $r->ukuran_sheet;
				(strlen($r->nm_produk) >= 35) ? $dv1 = '<div style="width:300px;white-space:normal">' : $dv1 = '';
				(strlen($r->nm_produk) >= 35) ? $dv2 = '</div>' : $dv2 = '';

				// CEK GUDANG
				$qq = $this->db->query("SELECT*FROM m_gudang_v3 g WHERE g.id_pelanggan='$r->id_pelanggan' AND g.id_produk='$r->id_produk' AND g.stat_s='On' ORDER BY g.tgl DESC, g.id DESC LIMIT 1");
				if($qq->num_rows() != 0){
					$vTgl = $this->m_fungsi->tglIndSkt($qq->row('tgl'));
					$vSa = ($qq->row('stok_awal') == 0) ? 0 : number_format($qq->row('stok_awal'),0,',','.');
					$vIn2 = ($qq->row('in') == 0) ? 0 : number_format($qq->row('in'),0,',','.');
					$vInRtr = ($qq->row('in_rtr') == 0) ? 0 : number_format($qq->row('in_rtr'),0,',','.');
					$vOut = ($qq->row('out') == 0) ? 0 : number_format($qq->row('out'),0,',','.');
					$vOutRtr = ($qq->row('out_rtr') == 0) ? 0 : number_format($qq->row('out_rtr'),0,',','.');
					$vSk = ($qq->row('stok_akhir') == 0) ? 0 : number_format($qq->row('stok_akhir'),0,',','.');
					$vTon = ($qq->row('stok_akhir') == 0 || $qq->row('stok_akhir') < 0) ? 0 : number_format($qq->row('stok_akhir') * $r->berat_bersih,0,',','.');
					$vKet = $qq->row('ket');
					if($qq->row()->updated_at != null){
						$upDt = strtoupper($this->m_fungsi->tglIndSkt(substr($qq->row()->updated_at, 0,10))).'. '.substr($qq->row()->updated_at, 10,6).' ( '.$qq->row()->updated_by.' )';
					}else{
						$upDt = strtoupper($this->m_fungsi->tglIndSkt(substr($qq->row()->created_at, 0,10))).'. '.substr($qq->row()->created_at, 10,6).' ( '.$qq->row()->created_by.' )';
					}
				}else{
					$vTgl = ''; $vSa = ''; $vIn2 = ''; $vInRtr = ''; $vOut = ''; $vOutRtr = ''; $vSk = ''; $vTon = ''; $vKet = null; $upDt = '';
				}
				$sumStokAkhir += $qq->row('stok_akhir');
				$sumTonase += $qq->row('stok_akhir') * $r->berat_bersih;

				// CEK NO. PO
				$cekPO = $this->db->query("SELECT*FROM trs_po p
				INNER JOIN trs_po_detail d ON p.no_po=d.no_po AND p.kode_po=d.kode_po
				WHERE p.status!='Close' AND p.status_kiriman='Open' AND p.id_pelanggan='$id_pelanggan' AND d.id_produk='$r->id_produk'
				GROUP BY p.status DESC,p.tgl_po,p.kode_po");
				($cekPO->num_rows() != 0 && $opsi == 'C') ? $infoPO = '<button type="button" class="btn btn-sm" style="padding:0" disabled><i class="fas fa-info-circle" style="color:#0d6efd"></i></button> ' : $infoPO = '';
				($opsi == 'C') ? $kt2 = $this->m_fungsi->kualitas($r->kualitas, $r->flute) : $kt2 = '-';

				$html .= '<tr style="vertical-align:top">
					<td style="padding:6px;text-align:center">'.$i.'</td>
					<td style="padding:6px">'.$dv1.$infoPO.$kat.$r->nm_produk.$dv2.'</td>
					<td style="padding:6px;text-align:center">'.$vTgl.'</td>
					<td style="padding:6px">'.$upDt.'</td>
					<td style="padding:6px;text-align:center">'.strtolower($uk).'</td>
					<td style="padding:6px;text-align:center">'.$r->flute.'</td>
					<td style="padding:6px;text-align:center">'.$kt2.'</td>
					<td style="padding:6px;text-align:right">'.$vSa.'</td>
					<td style="padding:6px;text-align:right">'.$vIn2.'</td>
					<td style="padding:6px;text-align:right">'.$vInRtr.'</td>
					<td style="padding:6px;text-align:right">'.$vOut.'</td>
					<td style="padding:6px;text-align:right">'.$vOutRtr.'</td>
					<td style="padding:6px;text-align:right">'.$vSk.'</td>
					<td style="padding:6px;text-align:right">'.$vTon.'</td>
					<td style="padding:6px">'.$vKet.'</td>
				</tr>';
			}
			// TOTAL
			if($gudang->num_rows() > 1){
				$html .= '<tr>
					<td style="padding:6px;text-align:right;font-weight:bold" colspan="12">TOTAL</td>
					<td style="padding:6px;text-align:right;font-weight:bold">'.number_format($sumStokAkhir).'</td>
					<td style="padding:6px;text-align:right;font-weight:bold">'.number_format($sumTonase).'</td>
					<td style="padding:6px"></td>
				</tr>';
			}
		$html .= '</table>';

		echo json_encode(array(
			'html' => $html,
		));
	}

	function plhOS()
	{
		$id_sales = $this->session->userdata('id_sales');
		$tahun = $_POST["tahun"];
		$pelanggan = $_POST["pelanggan"];
		$no_po = $_POST["no_po"];
		$rincian = $_POST["rincian"];
		$opsi = $_POST["opsi"];
		$sts = $_POST["sts"];
		$html = '';
		$htmlPO = '';
		($no_po == "") ? $w_nopo = '' : $w_nopo = "AND p.kode_po='$no_po'";
		if(in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User', 'Marketing'])){
			if($sts == "" || $sts == "OPEN"){
				$wherePO = "AND (p.status='Open' OR p.status='Approve')";
			}else if($sts == "CLOSE"){
				$wherePO = "AND p.status='Close'";
			}else{
				$wherePO = "";
			}
		}else{
			$wherePO = "AND p.status='Approve'";
		}
		if($opsi == "" || $opsi == "OPEN"){
			$w_opsi = "AND p.status_kiriman='Open'";
		}else if($opsi == "CLOSE"){
			$w_opsi = "AND p.status_kiriman='Close'";
		}else{
			$w_opsi = "";
		}
		$data = $this->db->query("SELECT*FROM trs_po p
		WHERE p.tgl_po LIKE '%$tahun%' AND p.id_pelanggan='$pelanggan' $w_nopo $wherePO $w_opsi
		GROUP BY p.kode_po
		ORDER BY p.tgl_po,p.kode_po");
		$htmlPO .='<option value="">PILIH</option>';
		foreach($data->result() as $r){	
			$htmlPO .='<option value="'.$r->kode_po.'">'.$r->kode_po.'</option>';
		}
		if($data->num_rows() > 0){
			if($rincian == 'LIST'){
				$kopKet = '<th style="padding:5px 10px;text-align:center;border:1px solid #aaa">O S</th>';
				$kopBtn = '';
			}else{
				$kopKet = '<th style="padding:5px 10px;text-align:center;border:1px solid #aaa">KIRIM</th>
				<th style="padding:5px 10px;text-align:center;border:1px solid #aaa">O S</th>';
				$kopBtn = '<td style="background:#adb5bd;padding:5px;border:1px solid #aaa"></td>';
			}
			$html .='<table>
				<tr>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">NO</th>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">ITEM</th>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">UKURAN</th>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">KUALITAS</th>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">FLUTE</th>
					<th style="padding:5px;text-align:center;border:1px solid #aaa">QTY</th>
					'.$kopKet.'
				</tr>';
				foreach($data->result() as $r){
					if(in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User'])){
						if($r->status_kiriman == 'Open'){
							$aksi = 'onclick="closePengiriman('."'".$r->id."'".','."'Close'".')';
							$bgBtn = 'btn-danger';
							$txtBtn = 'close';
						}else{
							$aksi = 'onclick="closePengiriman('."'".$r->id."'".','."'Open'".')';
							$bgBtn = 'btn-info';
							$txtBtn = 'open';
						}
						$btnBtl = '<button type="button" class="btn btn-xs '.$bgBtn.'" style="font-weight:bold" '.$aksi.'">'.$txtBtn.'</button>';
					}else{
						$btnBtl = '-';
					}
					($r->status_app3 != 'Y') ? $ketPO = ';font-style:italic' : $ketPO = ';font-weight:bold';
					($r->aktif == 0 || $r->aktif == '0') ? $aktifPO = ' <button class="btn btn-xs btn-danger" style="padding:0 2px;font-weight:bold;cursor:default">CLOSE</button>' : $aktifPO = '';
					$html .='<tr>
						<td style="background:#adb5bd;padding:5px;border:1px solid #aaa'.$ketPO.'" colspan="6">'.$r->kode_po.$aktifPO.'</td>
						'.$kopBtn.'
						<td style="background:#adb5bd;padding:5px;border:1px solid #aaa;font-weight:bold;text-align:center">'.$btnBtl.'</td>
					</tr>';
					$detail = $this->db->query("SELECT*FROM trs_po_detail d
					INNER JOIN m_produk i ON d.id_produk=i.id_produk
					WHERE d.kode_po='$r->kode_po'");
					$i = 0;
					foreach($detail->result() as $d){
						$i++;
						($d->kategori == 'K_BOX') ? $ukuran = $d->ukuran : $ukuran = $d->ukuran_sheet;
						if($rincian == 'LIST'){
							if($this->session->userdata('level') == 'Admin'){
								$spanS = '<td style="padding:5px;border:1px solid #aaa;text-align:center">
										<span style="vertical-align:top;font-style:italic;font-size:12px">'.$d->id_produk.'</span>
									</td>
								</tr>';
							}else{
								$spanS = '<td style="padding:5px;border:1px solid #aaa;text-align:center"></td></tr>';
							}
						}else{
							$spanS = '';
						}
						// ADD GUDANG
						if($rincian == 'REKAP'){
							$cG = $this->db->query("SELECT*FROM m_gudang WHERE gd_id_pelanggan='$d->id_pelanggan' AND gd_id_produk='$d->id_produk' AND gd_kode_po='$d->kode_po'");
							if(in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User']) && $cG->num_rows() == 0 && $r->status_kiriman == 'Open'){
								$adGd = ' <button type="button" class="btn btn-xs btn-secondary" style="font-weight:bold" onclick="addGudangLap('."'".$d->id."'".','."'OPEN'".')">+</button>';
							}else if(in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User']) && $cG->num_rows() != 0 && $r->status_kiriman == 'Open'){
								$cG2 = $this->db->query("SELECT*FROM m_gudang WHERE gd_id_pelanggan='$d->id_pelanggan' AND gd_id_produk='$d->id_produk' AND gd_kode_po='$d->kode_po' AND gd_status='Open'");
								($cG2->num_rows() != 0) ? $adGd = ' <button type="button" class="btn btn-xs btn-danger" style="font-weight:bold" onclick="addGudangLap('."'".$d->id."'".','."'CLOSE'".')">x</button>' : $adGd = '';
							}else{
								$adGd = $i;
							}
						}else{
							$adGd = $i;
						}

						(strlen($d->nm_produk) >= 35) ? $dv1 = '<div style="width:300px;white-space:normal">' : $dv1 = '';
						(strlen($d->nm_produk) >= 35) ? $dv2 = '</div>' : $dv2 = '';
						$html .='<tr style="vertical-align:top">
							<td style="padding:5px;border:1px solid #aaa;text-align:center">'.$adGd.'</td>
							<td style="padding:5px;border:1px solid #aaa">'.$dv1.$d->nm_produk.$dv2.'</td>
							<td style="padding:5px;border:1px solid #aaa">'.$ukuran.'</td>
							<td style="padding:5px;border:1px solid #aaa">'.$this->m_fungsi->kualitas($d->kualitas, $d->flute).'</td>
							<td style="padding:5px;border:1px solid #aaa;text-align:center">'.$d->flute.'</td>
							<td style="padding:5px;border:1px solid #aaa;font-weight:bold;text-align:right">'.number_format($d->qty,0,',','.').'</td>
							'.$spanS.'
						';
						$kirim = $this->db->query("SELECT SUM(r.qty_muat) AS tot_muat,COUNT(p.id) AS cpl,r.*,p.* FROM m_rencana_kirim r
						INNER JOIN pl_box p ON r.rk_kode_po=p.no_po AND r.rk_urut=p.no_pl_urut AND r.id_pl_box=p.id
						WHERE p.no_po='$d->kode_po' AND r.id_produk='$d->id_produk'
						GROUP BY r.rk_tgl,r.id_pelanggan,r.id_produk,r.rk_kode_po,r.rk_urut");
						$sumKirim = 0;
						$sumRetur = 0;
						if($kirim->num_rows() > 0){
							foreach($kirim->result() as $k){
								$ii = (((rand(1, 999) * 888) - 777) + 666) * 123;
								$retur = $this->db->query("SELECT*FROM m_rencana_kirim_retur
								WHERE rtr_tgl='$k->tgl' AND rtr_id_pelanggan='$k->id_pelanggan' AND rtr_id_produk='$k->id_produk' AND rtr_kode_po='$k->rk_kode_po' AND rtr_urut='$k->rk_urut'");
								// LIST
								if($rincian == 'LIST'){
									if($r->status_kiriman == 'Open' && $retur->num_rows() == 0 && in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User'])){
										$btnRetur = '<button type="button" class="btn btn-xs btn-warning" style="font-weight:bold;padding:2px 6px" onclick="returKiriman('."'".$ii."'".')">+</button>
											<input type="hidden" id="h_tot_muat_'.$ii.'" value="'.$k->tot_muat.'">
											<input type="hidden" id="h_tgl_'.$ii.'" value="'.$k->tgl.'">
											<input type="hidden" id="h_id_pelanggan_'.$ii.'" value="'.$k->id_pelanggan.'">
											<input type="hidden" id="h_id_produk_'.$ii.'" value="'.$k->id_produk.'">
											<input type="hidden" id="h_kode_po_'.$ii.'" value="'.$k->rk_kode_po.'">
											<input type="hidden" id="h_urut_'.$ii.'" value="'.$k->rk_urut.'">
											<input type="hidden" id="h_no_surat_'.$ii.'" value="'.$k->no_surat.'">
											<input type="hidden" id="h_plat_'.$ii.'" value="'.$k->no_kendaraan.'">';
									}else{
										$btnRetur = '';
									}
									// JIKA SJ LEBIH DARI 1 DI 1 PO
									if($k->cpl > 1){
										$txtNote = strtoupper($this->m_fungsi->getHariIni($k->tgl)).', '.strtoupper($this->m_fungsi->tglIndSkt($k->tgl)).' - '.$k->cpl.' SURAT JALAN - '.$k->no_kendaraan;
									}else{
										$txtNote = strtoupper($this->m_fungsi->getHariIni($k->tgl)).', '.strtoupper($this->m_fungsi->tglIndSkt($k->tgl)).' - '.$k->no_surat.' - '.$k->no_kendaraan;
									}
									$html .='<tr>
										<td style="padding:5px;border-left:1px solid #aaa"></td>
										<td style="padding:5px" colspan="4">- '.$txtNote.'</td>
										<td style="padding:5px;text-align:right">'.number_format($k->tot_muat,0,',','.').'</td>
										<td style="padding:5px;border-right:1px solid #aaa;text-align:center">'.$btnRetur.'</td>
										<td style="padding:5px;text-align:center">'.$k->note.'</td>
									</tr>';
									// RETUR
									if($retur->num_rows() != 0){
										(in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User'])) ? $delR = '<button type="button" class="btn btn-xs btn-danger" style="font-weight:bold" onclick="deleteReturkiriman('."'".$retur->row()->id."'".')">x</button>' : $delR = '';
										$html .='<tr>
											<td style="padding:5px;border-left:1px solid #aaa"></td>
											<td style="padding:5px" colspan="4"><span style="font-weight:bold">>>></span> '.strtoupper($this->m_fungsi->getHariIni($retur->row()->rtr_tgl)).', '.strtoupper($this->m_fungsi->tglIndSkt($retur->row()->rtr_tgl)).' - '.$retur->row()->rtr_ket.'</td>
											<td style="padding:5px;text-align:right;font-style:italic">'.number_format($retur->row()->rtr_jumlah,0,',','.').'</td>
											<td style="padding:5px;text-align:center;border-right:1px solid #aaa">
												<span class="btn btn-xs btn-secondary" style="font-weight:bold;cursor:default">retur</span>
												'.$delR.'
											</td>
										</tr>';
									}
									if($r->status_kiriman == 'Open' && $retur->num_rows() == 0 && in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User'])){
										$html .='<tr class="tr tampilkantr-'.$ii.'" style="display:none">
											<td style="padding:5px;border-left:1px solid #aaa"></td>
											<td style="padding:5px;vertical-align:top">
												<input type="date" class="form-control" id="rtr_tgl_'.$ii.'">
											</td>
											<td style="padding:5px" colspan="3">
												<textarea class="form-control" id="rtr_ket_'.$ii.'" placeholder="ALASAN RETUR '.$k->no_surat.'" style="resize:none" oninput="this.value=this.value.toUpperCase()"></textarea>
											</td>
											<td style="padding:5px;vertical-align:top">
												<input type="number" class="form-control" id="rtr_jumlah_'.$ii.'" placeholder="0" style="padding:7px 6px;height:100%;width:70px;text-align:right">
											</td>
											<td style="padding:5px;vertical-align:top;text-align:center;border-right:1px solid #aaa">
												<button type="button" class="btn btn-xs btn-secondary" style="font-weight:bold" onclick="addReturKiriman('."'".$ii."'".')">retur</button>
											</td>
										</tr>';
									}
								}
								$sumKirim += $k->tot_muat;
								$sumRetur += ($retur->num_rows() == 0) ? 0 : $retur->row()->rtr_jumlah;
							}
						}
						// PERHITUNGAN
						$sisa = ($sumKirim - $sumRetur) - $d->qty;
						($sisa <= 0) ? $bgtd = ';background:#74c69d' : $bgtd = ';background:#ff758f';
						($sisa <= 0) ? $txtSisa = number_format($sisa,0,',','.') : $txtSisa = '+'.number_format($sisa,0,',','.');
						// REKAP
						if($rincian == 'REKAP'){
							($sumRetur != 0) ? $txtRtr = ' <span style="font-style:italic;font-weight:normal">('.number_format($sumRetur,0,',','.').')</span>' : $txtRtr = '';
							$html .='<td style="padding:5px;font-weight:bold;text-align:right;border:1px solid #aaa">'.number_format($sumKirim,0,',','.').$txtRtr.'</td>
								<td style="padding:5px;font-weight:bold;text-align:right;border:1px solid #aaa'.$bgtd.'">'.$txtSisa.'</td>
							</tr>';
						}
						if($rincian == 'LIST'){
							if($kirim->num_rows() > 0){
								if($sumRetur != 0){
									$html .='<tr>
										<td style="padding:5px;font-weight:bold;text-align:right;border-left:1px solid #aaa" colspan="5">TOTAL RETUR</td>
										<td style="padding:5px;font-weight:bold;text-align:right">'.number_format($sumRetur,0,',','.').'</td>
										<td style="padding:5px;border-right:1px solid #aaa"></td>
									</tr>';
								}
								$html .='<tr>
									<td style="padding:5px;font-weight:bold;text-align:right;border-bottom:1px solid #aaa;border-left:1px solid #aaa" colspan="5">TOTAL KIRIMAN</td>
									<td style="padding:5px;font-weight:bold;text-align:right;border-bottom:1px solid #aaa">'.number_format($sumKirim,0,',','.').'</td>
									<td style="padding:5px;font-weight:bold;text-align:right;border-bottom:1px solid #aaa;border-right:1px solid #aaa'.$bgtd.'">'.$txtSisa.'</td>
								</tr>';
							}
						}
					}
				}
			$html .='<input type="hidden" id="h_tr" value=""></table>';
		}else{
			$html .='DATA KOSONG!';
		}
		echo json_encode([
			'html' => $html,
			'no_po' => $no_po,
			'htmlPO' => $htmlPO,
		]);
	}

	function closePengiriman()
	{
		$id_po = $_POST["id_po"];
		$opsi = $_POST["opsi"];

		$this->db->set('status_kiriman', $opsi);
		$this->db->where('id', $id_po);
		$close_po = $this->db->update('trs_po');
		echo json_encode([
			'close_po' => $close_po,
		]);
	}

	function addReturKiriman()
	{
		$result = $this->m_laporan->addReturKiriman();
		echo json_encode($result);
	}

	function deleteReturkiriman()
	{
		$result = $this->m_laporan->deleteReturkiriman();
		echo json_encode($result);
	}

	function addGudangLap()
	{
		$result = $this->m_laporan->addGudangLap();
		echo json_encode($result);
	}

	function load_rekap_omset()
	{
		$html   = '';

		$th_hub = $this->input->post('th_hub');
		if($th_hub){
			$tahun  = $th_hub;
		}else{
			$tahun  = date('Y');
		}
		
		$query  = $this->db->query("SELECT b.id_hub,e.nm_hub,b.id_pelanggan,d.nm_pelanggan,sum(c.qty*price_inc)total_hub, YEAR(b.tgl_po)th
		from trs_po b 
		JOIN trs_po_detail c ON b.no_po=c.no_po 
		JOIN m_pelanggan d ON d.id_pelanggan=b.id_pelanggan
		JOIN m_hub e ON e.id_hub=b.id_hub
		where YEAR(b.tgl_po) in ('$tahun') 
		group by b.id_pelanggan,d.nm_pelanggan,b.id_hub,e.nm_hub,YEAR(b.tgl_po)
		ORDER BY id_hub,id_pelanggan
		")->result();

		$html .='<div style="padding-bottom:20px;font-weight:bold">';
		$html .='<table class="table table-bordered table-striped">
		<thead class="color-tabel">
			<tr>
				<th style="text-align:center">NO</th>
				<th style="text-align:center">Nama HUB</th>
				<th style="text-align:center">Nama Customer</th>
				<th style="text-align:center">OMSET</th>
				<th style="text-align:center">SISA PLAFON</th>
				<th style="text-align:center">TAHUN</th>
			</tr>
		</thead>';
		$i            = 0;
		$total        = 0;
		$total_rata   = 0;
		$sisa_hub     = 0;
		if($query)
		{
			foreach($query as $r){
				$i++;
				$html .= '</tr>
					<td style="text-align:center">'.$i.'</td>
					<td style="text-align:left">'.$r->nm_hub.'</td>
					<td style="text-align:left">'.$r->nm_pelanggan.'</td>
					<td style="text-align:right">'.number_format($r->total_hub, 0, ",", ".").'</td>
					<td style="text-align:right">'.number_format(4800000000-$r->total_hub, 0, ",", ".").'</td>
					<td style="text-align:right">'.$tahun.'</td>
				</tr>';
				$total    += $r->total_hub;
				$sisa_hub += 4800000000-$r->total_hub;
			}
			
			$html .='<tr>
					<th style="text-align:center" colspan="3" >Total</th>
					<th style="text-align:right">'.number_format($total, 0, ",", ".").'</th>
					<th style="text-align:right">'.number_format($sisa_hub, 0, ",", ".").'</th>
					<th style="text-align:right"></th>
				</tr>
				';
			
			$html .='</table>
			</div>';
		}else{
			$html .='<tr>
				<th style="text-align:center" colspan="4" >Data Kosong</th>
			</tr>
			';
		
		$html .='</table>
		</div>';
		}

		echo $html;
		
	}

	function load_data()
	{
		$jenis = $this->uri->segment(3);
		$data = array();

		if ($jenis == "rekap_omset") {
			
			$th_hub = $this->input->post('th_hub');
			if($th_hub){
				$tahun  = $th_hub;
			}else{
				$tahun  = date('Y');
			}
			
			$query = $this->m_master->query("SELECT b.id_hub,e.nm_hub,b.id_pelanggan,d.nm_pelanggan,sum(c.qty*price_inc)total_hub, YEAR(b.tgl_po)th
			from trs_po b 
			JOIN trs_po_detail c ON b.no_po=c.no_po 
			JOIN m_pelanggan d ON d.id_pelanggan=b.id_pelanggan
			JOIN m_hub e ON e.id_hub=b.id_hub
			where YEAR(b.tgl_po) in ('$tahun') 
			group by b.id_pelanggan,d.nm_pelanggan,b.id_hub,e.nm_hub,YEAR(b.tgl_po)
			ORDER BY id_hub,id_pelanggan")->result();
			$i = 1;
			foreach ($query as $r) {
				$row          = array();
				$row[]        = '<div class="text-center">'.$i.'</div>';
				$row[]        = $r->nm_hub;
				$row[]        = $r->nm_pelanggan; 
				$row[]        = '<div class="text-right"><b>'. number_format($r->total_hub, 0, ",", "."). '</b></div>';
				$row[]        = '<div class="text-right"><b>'. number_format(4800000000-$r->total_hub, 0, ",", "."). '</b></div>';
				$row[]        = '<div class="text-center">'.$tahun.'</div>';

				$id_hub       = $r->id_hub;
				$cekpo    = $this->db->query("SELECT * FROM trs_po WHERE id_hub='$id_hub'")->num_rows();

				$data[] = $row;
				$i++;
			}
		}

		$output = array(
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	function Laporan_Stok()
	{

		$query = $this->m_master->query("SELECT * FROM m_produk ORDER BY id_produk ");

		$html = '';


		if ($query->num_rows() > 0) {

			$html .= '<table width="100%" border="0" cellspacing="0" style="font-size:14px;font-family: ;">
                        <tr style="font-weight: bold;">
                            <td colspan="4" align="center">
                              <h1> Laporan Stok</h1>
                              
                            </td>
                        </tr>
                 </table><br>';

			$html .= '<table width="100%" border="1" cellspacing="0" style="font-size:14px;font-family: ;">
                        <tr>
                            <th align="center">ID Produk</th>
                            <th align="center">Nama Produk</th>
                            <th align="center">Satuan</th>
                            <th align="center">Stok</th>
                        </tr>';
			$tot_stok = 0;
			foreach ($query->result() as $r) {
				$html .= '
                            <tr>
                                <td align="center">' . $r->id_produk . '</td>
                                <td align="center">' . $r->nm_produk . '</td>
                                <td align="center">' . $r->satuan . '</td>
                                <td align="center">' . number_format($r->stok, 0, ",", ".") . '</td>
                            </tr>';

				$tot_stok += $r->stok;
			}
			$html .= '
                            <tr style="background-color: #959a9a">
                                <td align="right" colspan="3">Total</td>
                                <td align="center">' . number_format($tot_stok, 0, ",", ".") . '</td>
                            </tr>';
			$html .= '
                 </table>';
		} else {
			$html .= '<h1> Data Kosong </h1>';
		}

		$judul = "Laporan Stok";

		if (/*$ctk*/'1' == '0') {
			echo $html;
		} else {
			header("Content-type: application/octet-stream");
			header("Content-Disposition: attachment; filename=$judul.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			$data['prev'] = $html;
			$this->load->view('view_excel', $data);
		}
	}

	function lap_cost($periode, $id_kategori, $ctk)
	{
		$data_tgl = $this->db->query("SELECT DATE_FORMAT(tanggal,'%d') day,tanggal FROM `tr_pemakaian` WHERE id_kategori='$id_kategori' AND DATE_FORMAT(tanggal,'%Y-%m') = '$periode' GROUP BY tanggal");

		$nm_kategori = $this->db->query("SELECT nm_kategori from m_kategori where id = '$id_kategori' ")->row("nm_kategori");
		$html = '';


		if ($data_tgl->num_rows() > 0) {
			$colspan = $data_tgl->num_rows() + 2;
			$tot_cost = 0;

			$html .= '<table width="100%" border="0" cellspacing="0" style="font-size:14px;font-family: ;">
                        <tr style="font-weight: bold;">
                            <td colspan="' . $colspan . '" align="center"><h1> COST ' . $nm_kategori . '</h1></td>
                        </tr>
                        <tr style="font-weight: bold;">
                            <td style="color:blue" colspan="2"><h2>' . $this->m_fungsi->periode_indonesia($periode . "-01") . '</h2>
                            <td colspan="' . $data_tgl->num_rows() . '" align="center"></td>
                        </tr>
                 </table>';

			$html .= '<table width="100%" border="1" cellspacing="0" style="font-size:14px;font-family: ;">
                        <tr style="font-weight: bold;">
                            <td>Tanggal</td>
                            <td>Harga Satuan</td>';
			foreach ($data_tgl->result() as $r) {
				$html .= '<td>' . $r->day . '</td>';
			}
			$html .= '
                             <td>Total Cost</td>
                        </tr>
                        <tr style="background-color:yellow;font-weight: bold;">
                            <td>Hasil Rewinder</td>
                            <td></td>';
			$tot_rewinder = 0;
			foreach ($data_tgl->result() as $r) {
				$rewinder =  $this->db->query("SELECT nominal FROM `m_rewinder` WHERE  tanggal = '" . $r->tanggal . "' ")->row();
				$html .= '<td align="right">' . number_format($rewinder->nominal, 2, ",", ".") . '</td>';
				$tot_rewinder += $rewinder->nominal;
			}
			$html .= '
                            <td align="right">' . number_format($tot_rewinder, 2, ",", ".") . '</td>
                        </tr>';

			$sub_kategori = $this->db->query("SELECT * FROM `m_sub_kategori` WHERE id_kategori='$id_kategori' and status='1' ORDER BY nm_sub_kategori ")->result();

			$tot_pemakaian = 0;
			foreach ($sub_kategori as $sub) {
				$html .= '
                             <tr style="font-weight: bold;">
                                <td>' . $sub->nm_sub_kategori . '</td>
                                <td></td>';
				foreach ($data_tgl->result() as $r) {

					$html .= '<td></td>';
				}
				$html .= '
                                <td></td>
                             </tr>';


				$produk = $this->db->query("SELECT * FROM `m_produk` WHERE id_kategori='$id_kategori' AND id_sub_kategori='" . $sub->id . "' and status='1' ORDER BY nm_produk ")->result();

				foreach ($produk as $pro) {
					$harga = $this->db->query("SELECT ifnull(harga,0) harga FROM `m_harga` WHERE id_produk='" . $pro->id . "' AND DATE_FORMAT(tanggal,'%Y-%m') = '$periode' ORDER BY id DESC limit 1");

					$html .= '
                                     <tr>
                                        <td style="padding-left:10px"> * ' . $pro->nm_produk . '</td>
                                        <td>' . ($harga->num_rows() > 0 ? number_format($harga->row()->harga, 2, ",", ".") : 0) . '</td>';

					$tot_cost_samping = 0;
					foreach ($data_tgl->result() as $r) {
						$pemakaian = $this->db->query("SELECT ifnull(nominal,0) nominal,ifnull(harga,0) harga FROM `tr_pemakaian` WHERE id_produk='" . $pro->id . "' AND tanggal = '" . $r->tanggal . "' limit 1");



						if ($pro->id == '55') {
							$jum_pemakaian = 0;
						} else if ($pro->id == '56') {
							$pemakaian = $this->db->query("SELECT sum(ifnull(nominal,0)) nominal,ifnull(harga,0) harga FROM `tr_pemakaian` WHERE id_produk in (53) AND tanggal = '" . $r->tanggal . "' limit 1");


							$pemakaian1 = $this->db->query("SELECT sum(ifnull(nominal,0)) nominal,ifnull(harga,0) harga FROM `tr_pemakaian` WHERE id_produk in (54) AND tanggal = '" . $r->tanggal . "' limit 1");


							$jum_pemakaian = ($pemakaian->num_rows() > 0 ? $pemakaian->row()->harga : 0) * ($pemakaian->num_rows() > 0 ? $pemakaian->row()->nominal : 0);

							$jum_pemakaian1 = ($pemakaian1->num_rows() > 0 ? $pemakaian1->row()->harga : 0) * ($pemakaian1->num_rows() > 0 ? $pemakaian1->row()->nominal : 0);

							$jum_pemakaian = ($jum_pemakaian + $jum_pemakaian1) * 0.03;
						} else {

							$jum_pemakaian = ($pemakaian->num_rows() > 0 ? $pemakaian->row()->harga : 0) * ($pemakaian->num_rows() > 0 ? $pemakaian->row()->nominal : 0);
						}

						$html .= '<td align="right">' . number_format(round($jum_pemakaian), 2, ",", ".") . '</td>';

						$tot_cost_samping += $jum_pemakaian;
					}


					$html .= '
                                        <td align="right">' . number_format($tot_cost_samping, 2, ",", ".") . '</td>
                                     </tr>';
				}

				if ($id_kategori == '3') {

					$html .= '
                                 <tr style="font-weight: bold;">
                                    <td>Total </td>
                                    <td></td>';
					foreach ($data_tgl->result() as $r) {
						$pemakaian = $this->db->query("SELECT SUM(nominal) nominal FROM ( SELECT  ((nominal) * (harga)) nominal FROM tr_pemakaian a WHERE id_sub_kategori = '" . $sub->id . "' AND tanggal ='" . $r->tanggal . "' and id_produk <> 55)z")->row("nominal");

						$pemakaian1 = $this->db->query("SELECT SUM(nominal) nominal FROM ( SELECT  ((nominal) * (harga))nominal FROM tr_pemakaian a WHERE id_sub_kategori = '" . $sub->id . "' AND tanggal ='" . $r->tanggal . "' and id_produk in (53,54) )z")->row("nominal");

						if ($sub->id == '17') {
							$pemakaian = $pemakaian + ($pemakaian1 * 0.03);
						}
						$html .= '<td align="right">' . number_format(round($pemakaian), 2, ",", ".") . '</td>';
					}
					$html .= '
                                    <td></td>
                                 </tr>
                                 <tr style="background-color:#3cd7ea;font-weight: bold;">
                                    <td>BIAYA ' . $sub->nm_sub_kategori . ' / KG PAPER</td>
                                    <td></td>';
					foreach ($data_tgl->result() as $r) {
						$pemakaian = $this->db->query("SELECT SUM(nominal) nominal FROM ( SELECT  ((nominal) * (harga)) nominal FROM tr_pemakaian a WHERE id_sub_kategori = '" . $sub->id . "' AND tanggal ='" . $r->tanggal . "' and id_produk <> '55' )z")->row("nominal");

						$rewinder = $this->db->query("SELECT * FROM m_rewinder WHERE  tanggal ='" . $r->tanggal . "'")->row("nominal");

						if ($sub->id == '17') {
							# code...
							$biaya =  ($pemakaian / $rewinder) + (($pemakaian * 0.03) / $rewinder);
						} else {
							$biaya =  ($pemakaian / $rewinder);
						}

						$html .= '<td align="right">' . number_format($biaya, 2, ",", ".") . '</td>';
					}
					$html .= '
                                    <td></td>
                                 </tr>';
				}
			}
			if ($id_kategori != '3') {
				$html .= '
                         <tr style="font-weight: bold;">
                            <td>Total ' . $nm_kategori . '</td>
                            <td></td>';
				$tot_cost = 0;
				foreach ($data_tgl->result() as $r) {

					$tot_pemakaian = $this->db->query("SELECT  SUM(pemakaian) pemakaian FROM (
                                      SELECT (nominal * harga) pemakaian FROM tr_pemakaian a WHERE tanggal ='" . $r->tanggal . "' AND id_kategori = '$id_kategori' )z
                                        ")->row("pemakaian");



					$html .= '<td align="right">' . number_format($tot_pemakaian, 2, ",", ".") . '</td>';
					$tot_cost += $tot_pemakaian;
				}

				//total cost samping
				$tot_cost_samping_bawah = $this->db->query("SELECT sum(total) total FROM ( SELECT ((nominal) * (harga)) total  FROM `tr_pemakaian` 
                                 WHERE DATE_FORMAT(tanggal,'%Y-%m') = '$periode' AND id_kategori = '$id_kategori' AND id_produk NOT IN (28,29,30,31,32,33) )z")->row("total");
				$html .= '
                            <td align="right">' . number_format($tot_cost_samping_bawah, 2, ",", ".") . '</td>
                        </tr>
                         <tr style="font-weight: bold;background-color:#3cd7ea">
                            <td>BIAYA ' . $nm_kategori . ' /KG PAPER </td>
                            <td></td>';
				foreach ($data_tgl->result() as $r) {
					$rewinder =  $this->db->query("SELECT nominal FROM `m_rewinder` WHERE  tanggal = '" . $r->tanggal . "' ")->row();
					$tot_bahan_baku =  $this->db->query("SELECT  SUM(pemakaian) nominal FROM (
                                      SELECT (nominal * harga) pemakaian FROM tr_pemakaian a WHERE tanggal ='" . $r->tanggal . "' AND id_kategori = '$id_kategori' )z
                                        ")->row("nominal");


					$biaya = $tot_bahan_baku / $rewinder->nominal;
					$html .= '<td align="right">' . number_format($biaya, 2, ",", ".") . '</td>';
				}
				$html .= '
                            <td></td>
                        </tr>';
			}

			$html .= '
                    </table>';
		} else {
			$html .= '<h1> Data Kosong </h1>';
		}

		$kategori = $this->db->query("SELECT nm_kategori from m_kategori WHERE id='$id_kategori' ")->row("nm_kategori");

		$kategori = str_replace(",", "", $kategori);
		$judul = "Laporan Cost " . $kategori . " periode " . $periode;

		if ($ctk == '0') {
			echo $html;
		} else {
			header("Content-type: application/octet-stream");
			header("Content-Disposition: attachment; filename=$judul.xls");
			header("Pragma: no-cache");
			header("Expires: 0");
			$data['prev'] = $html;
			$this->load->view('view_excel', $data);
		}
	}

	public function cetak_anu()
	{
		$data = array(
			'judul' => "Invoice",
			'hub' => $this->db->query("SELECT * FROM m_anu where nm_web is not null order by id")->result(),
		);
		$this->load->view('header', $data);
		$this->load->view('anu');
		$this->load->view('footer');
	}

	function Tampil_anu()
	{
		$html   = '';
		$id     = $_POST["id"];
		$data   = $this->db->query("SELECT*,DATE_FORMAT(tgl_awal, '%d/%m/%Y') as tanggal_awal,DATE_FORMAT(DATE_ADD(tgl_awal, INTERVAL 364 DAY), '%d/%m/%Y') AS tanggal_akhir FROM m_anu where id_hub='$id' ")->row();
		

		$html .= '
					<div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-condensed">
                                
                                <tbody>
                                    <tr style="border:none">
                                        <td><strong>Deskripsi</strong></td>
                                        <td width="20%" class="text-center"><strong>Jumlah</strong></td>
                                    </tr>
                                    <tr>
                                        <td>eCommerce Business Hosting Server SG - '.$data->nm_web.' ('.$data->tanggal_awal.' - '.$data->tanggal_akhir.') *</td>
                                        <td class="text-center">Rp. 1.550,000</td>
                                    </tr>
                                                                    <tr>
                                        <td>Produk Tambahan ('.$data->nm_web.') - SSL Certificates - Geotrust True BusinessID ('.$data->tanggal_awal.' - '.$data->tanggal_akhir.')</td>
                                        <td class="text-center">Rp. 1.273,000</td>
                                    </tr>
                                    <tr>
                                        <td>Produk Tambahan ('.$data->nm_web.') - SSL Certificates - SSL Secure Site ('.$data->tanggal_awal.' - '.$data->tanggal_akhir.') *</td>
                                        <td class="text-center">Rp. 620,000</td>
                                    </tr>
                                    <tr>
                                        <td>Produk Tambahan ('.$data->nm_web.') - SiteLock - Lite Fix ('.$data->tanggal_awal.' - '.$data->tanggal_akhir.') *</td>
                                        <td class="text-center">Rp. 550,000</td>
                                    </tr>
                                    <tr>
                                        <td>Domain Registration - '.$data->nm_web.' - 1 Tahun/s ('.$data->tanggal_awal.' - '.$data->tanggal_akhir.')<br />
                                        + DNS Management<br />
                                        + ID Protection *</td>
                                            <td class="text-center">Rp. 80,000</td>
                                        </tr>
                                    <tr>
                                        <td class="total-row text-right"><strong>Sub Total</strong></td>
                                        <td class="total-row text-center">Rp. 4,073,000</td>
                                    </tr>
                                    <tr>
                                        <td class="total-row text-right"><strong>11.00% PPN</strong></td>
                                        <td class="total-row text-center">Rp. 448,030</td>
                                    </tr>
                                                                                                                                  <tr>
                                        <td class="total-row text-right"><strong>Kredit</strong></td>
                                        <td class="total-row text-center">Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td class="total-row text-right"><strong>Total</strong></td>
                                        <td class="total-row text-center">Rp. 4,521,030</td>
                                    </tr>
                                </tbody>
                                
                            </table>
                        </div>
                    </div>';

		echo $html;
	}
}
