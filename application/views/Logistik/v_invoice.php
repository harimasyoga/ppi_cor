<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6" style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
					<!-- <h1><b>Data Logistik</b> </h1> -->
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<!-- <li class="breadcrumb-item active"><a href="#"><?= $judul ?></a></li> -->
					</ol>
				</div>
			</div>
		</div><!-- /.container-fluid -->
	</section>

	<style>
		.bg-expired {
			position: relative;
		}

		.bg-expired::before {
			content: "";
			position: absolute;
			top: -12px;
			right: -12px;
			bottom: -12px;
			left: -12px;
			background: #f00;
			opacity: 0.2;
		}

		.tr2:hover {
			background-color: rgba(225, 225, 225, 0.5);
		}

		/* Chrome, Safari, Edge, Opera */
		input::-webkit-outer-spin-button,
		input::-webkit-inner-spin-button {
			-webkit-appearance: none;
			margin: 0;
		}
	</style>

	<section class="content">
		<div class="card shadow row-input" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>INPUT INVOICE</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<form role="form" method="post" id="myForm">
				<div class="card-body">
					<div class="col-md-12">
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Status Invoice</div>
							<div class="col-md-3">
								<select id="cek_inv" name="cek_inv" class="form-control select2" style="width: 100%" onchange="cek_invoice()">
									<option value="baru">BARU</option>
									<option value="revisi">REVISI</option>
								</select>
								<input type="hidden" name="cek_inv2" id="cek_inv2">
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Type</div>
							<div class="col-md-3">
								<input type="hidden" name="sts_input" id="sts_input">
								<input type="hidden" name="jenis" id="jenis" value="invoice">
								<input type="hidden" class="form-control" value="Add" name="status" id="status">
								<select name="type_po" id="type_po" class="form-control select2" style="width: 100%" onchange="noinv(),no_inv2()">
									<option value="">-- PILIH --</option>
									<option value="roll">Roll</option>
									<option value="sheet">Sheet</option>
									<option value="box">Box</option>
								</select>
								<input type="hidden" name="type_po2" id="type_po2">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Tanggal Invoice</div>
							<div class="col-md-3">
								<input type="date" id="tgl_inv" name="tgl_inv" class="form-control" autocomplete="off" placeholder="Tanggal Invoice" onchange="noinv(),no_inv2(),loadTOP()">
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Pajak</div>
							<div class="col-md-3">
								<select id="pajak" name="pajak" class="form-control select2" style="width: 100%" onchange="noinv(),no_inv2()">
									<option value="">-- PILIH --</option>
									<option value="ppn">PPN 11%</option>
									<option value="ppn_pph">PPN 11% + PPH22</option>
									<option value="nonppn">NON PPN</option>
								</select>
								<input type="hidden" name="pajak2" id="pajak2">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold;display:none" id="ppn_pilihan">
							<div class="col-md-2">Incl / Excl</div>
							<div class="col-md-9">
								<select id="inc_exc" name="inc_exc" class="form-control select2" style="width: 100%">
									<option value="Include">Include</option>
									<option value="Exclude">Exclude</option>
									<option value="nonppn_inc">Non PPN</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Tanggal SJ</div>
							<div class="col-md-3">
								<input type="date" id="tgl_sj" name="tgl_sj" class="form-control" autocomplete="off" placeholder="Tanggal Surat Jalan">
								<input type="hidden" name="id_pl_sementara" id="id_pl_sementara" value="">
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Tanggal Jatuh Tempo</div>
							<div class="col-md-3">
								<input type="date" id="tgl_tempo" name="tgl_tempo" class="form-control" autocomplete="off" placeholder="Jatuh Tempo" onchange="loadTOP()">
							</div>
						</div>
						<div class="card-body row" style="padding:1px 20px;font-weight:bold">
							<div class="col-md-8"></div>
							<div class="col-md-3">
								<div class="txt-top">top</div>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Customer</div>
							<div class="col-md-8">
								<select class="form-control select2" id="id_pl" name="id_pl" style="width: 100%" autocomplete="off" onchange="load_cs()" disabled>
								</select>
							</div>
							<div class="col-md-1">
								<button type="button" class="btn btn-primary" id="btn-search" onclick="load_sj()"><i class="fas fa-search"></i><b></b></button>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">No Invoice</div>
							<div class="col-md-1">
								<input type="hidden" id="id_inv" name="id_inv" class="input-border-none" autocomplete="off" readonly>
								<input type="hidden" id="no_inv_old" name="no_inv_old" class="input-border-none" autocomplete="off" readonly>
								<input style="height: calc(2.25rem + 2px);font-size: 1rem;" type="text" id="no_inv_kd" name="no_inv_kd" class="input-border-none" autocomplete="off" readonly>
							</div>
							<div class="col-md-1">
								<input style="height: calc(2.25rem + 2px);font-size: 1rem;" type="text" id="no_inv" name="no_inv" class="input-border-none" autocomplete="off" oninput="this.value = this.value.toUpperCase(), this.value = this.value.trim(); " readonly>
							</div>
							<div class="col-md-3">
								<input style="height: calc(2.25rem + 2px);font-size: 1rem;" type="text" id="no_inv_tgl" name="no_inv_tgl" class="input-border-none" autocomplete="off" readonly>
							</div>
							<div class="col-md-4"></div>
						</div>
						<hr>
						<div class="card-body row" style="padding:0 20px;font-weight:bold">
							<div class="col-md-12" style="font-family:Cambria;color:#4e73df;font-size:25px"><b>DIKIRIM KE</b></div>
						</div>
						<hr>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Kepada</div>
							<div class="col-md-10">
								<input type="hidden" id="id_perusahaan" name="id_perusahaan">
								<input type="text" id="kpd" name="kpd" class="form-control" autocomplete="off" placeholder="Kepada">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Nama Perusahaan</div>
							<div class="col-md-10">
								<input type="text" id="nm_perusahaan" name="nm_perusahaan" class="form-control" autocomplete="off" placeholder="Nama Perusahaan">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2" style="padding-right:0">Alamat Perusahaan</div>
							<div class="col-md-10">
								<textarea class="form-control" name="alamat_perusahaan" id="alamat_perusahaan" cols="30" rows="5" placeholder="Alamat Perusahaan"></textarea>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Pilihan Bank</div>
							<div class="col-md-10">
								<select class="form-control select2" id="bank" name="bank" style="width: 100%" autocomplete="off"></select>
							</div>
						</div>
						<hr>
						<div class="card-body row" style="padding:0 20px 20px;font-weight:bold">
							<div class="col-md-2" style="padding-right:0">List Item</div>
							<div class="col-md-10">&nbsp;
							</div>
						</div>
						<div class="card-body row" style="padding:0 20px 20px;font-weight:bold">
							<div class="col-md-12" style="overflow:auto;white-space:nowrap;" width="100%">
								<table id="datatable_input" class="table table-hover table- table-bordered table-condensed table-scrollable"></table>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body row" style="padding:0 20px 20px;font-weight:bold">
					<div class="col-md-12">
						<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
								<i class="fa fa-arrow-left"></i> Kembali</b>
						</button>
						<button type="button" class="btn btn-sm btn-primary" id="btn-simpan"><i class="fas fa-save"></i><b> Simpan</b></button>
					</div>
				</div>
				<br>
				<br>
			</form>
		</div>
	</section>

	<section class="content">
		<div class="card shadow list_akses" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>AKSES INVOICE</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card-body">
				<div class="card-body row" style="font-weight:bold;padding:6px">
					<div class="col-md-2">PILIH</div>
					<div class="col-md-3">
						<select id="slt_jenis" class="form-control select2" onchange="loadCustAkses()">
							<option value="">PILIH</option>
							<option value="BOX">BOX</option>
							<option value="ROLL">ROLL</option>
						</select>
					</div>
					<div class="col-md-7"></div>
				</div>
				<div class="axs akses_cust"></div>
				<div class="axs akses_sj_inv"></div>
				<div class="card-body row axs_pilih" style="font-weight:bold;padding:0 6px 6px;display:none">
					<div class="col-md-2">PILIH</div>
					<div class="col-md-3">
						<select id="slt_pilih" class="form-control select2" onchange="btnCartAkses()">
							<option value="">PILIH</option>
							<option value="izin_bc">BC</option>
							<option value="izin_faktur">FAKTUR</option>
							<option value="izin_resi">NO. RESI</option>
							<option value="izin_inv_terima">INV. DITERIMA</option>
							<option value="izin_mutasi">MUTASI</option>
							<option value="izin_sj_balik">SJ BALIK</option>
						</select>
					</div>
					<div class="col-md-7"></div>
				</div>
				<div class="axs akses_add"></div>
				<input type="hidden" id="cart-akses" value="">
				<div style="overflow:auto;white-space:nowrap">
					<div class="axs akses_list"></div>
				</div>
				<div class="axs akses_simpan"></div>
			</div>
		</div>

		<div class="card shadow list_sj" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>LIST SURAT JALAN</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card shadow mb-3">
				<div class="card-body">
					<?php if (in_array($this->session->userdata('level'), ['Admin', 'Laminasi', 'Keuangan1', 'Owner'])) { ?>
						<div style="margin-bottom:12px">
							<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
									<i class="fa fa-arrow-left"></i> Kembali</b>
							</button>
						</div>
					<?php } ?>
					<div class="card-body row" style="font-weight:bold;padding:12px 6px 6px">
						<div class="col-md-2">TAHUN</div>
						<div class="col-md-2">
							<select class="form-control select2" id="ll_tahun" onchange="listNomerSJ()">
								<?php
								$thang = date("Y");
								$thang_maks = $thang + 2;
								$thang_min = $thang - 2;
								for ($th = $thang_min; $th <= $thang_maks; $th++) { ?>
									<?php if ($th == $thang) { ?>
										<option selected value="<?= $th ?>"> <?= $thang ?> </option>
									<?php } else { ?>
										<option value="<?= $th ?>"> <?= $th ?> </option>
								<?php }
								} ?>
							</select>
						</div>
						<div class="col-md-8"></div>
					</div>
					<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
						<div class="col-md-2">PILIH</div>
						<div class="col-md-2">
							<select class="form-control select2" id="ll_pilih" onchange="listNomerSJ()">
								<option selected value="BOX">BOX</option>
								<option value="ROLL">ROLL</option>
							</select>
						</div>
						<div class="col-md-8"></div>
					</div>
					<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
						<div class="col-md-2">PAJAK</div>
						<div class="col-md-2">
							<select class="form-control select2" id="ll_pajak" onchange="listNomerSJ()">
								<option selected value="ppn">PPN</option>
								<option value="non">NON PPN</option>
							</select>
						</div>
						<div class="col-md-8"></div>
					</div>
					<div class="card-body row" style="padding:0 6px 6px">
						<div class="col-md-12">
							<div style="overflow:auto;white-space:nowrap">
								<table id="datatable1" class="table table-bordered table-striped">
									<thead>
										<tr>
											<th style="width:5%;padding:12px;text-align:center">NO.</th>
											<th style="width:8%;padding:12px;text-align:center">HARI, TGL</th>
											<th style="width:16%;padding:12px;text-align:center">NO. SJ</th>
											<th style="width:16%;padding:12px;text-align:center">NO. PO</th>
											<th style="width:31%;padding:12px;text-align:center">CUSTOMER</th>
											<th style="width:4%;padding:12px;text-align:center">PLAT</th>
											<th style="width:8%;padding:12px;text-align:center">EKSPEDISI</th>
											<th style="width:4%;padding:12px;text-align:center">AKSI</th>
											<th style="width:8%;padding:12px;text-align:center">SJ BALIK</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card shadow lap_inv" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>LAPORAN INVOICE</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card-body">
				<div style="margin-bottom:12px">
					<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
							<i class="fa fa-arrow-left"></i> Kembali</b>
					</button>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:12px 0 6px">
					<div class="col-md-1">TANGGAL</div>
					<div class="col-md-2">
						<input type="date" id="lap_tgl" class="form-control" onchange="plhLaporanInvoice()">
					</div>
					<div class="col-md-9"></div>
				</div>
				<div class="card-body row" style="padding:12px 0 6px">
					<div class="col-md-12">
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_lap_inv"></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card shadow list_exp" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>LAPORAN EXPIRED</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card-body">
				<div style="margin-bottom:12px">
					<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
							<i class="fa fa-arrow-left"></i> Kembali</b>
					</button>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:12px 0 6px">
					<div class="col-md-2">PILIH</div>
					<div class="col-md-3">
						<?php $qSales = $this->db->query("SELECT*FROM m_sales ORDER BY nm_sales"); ?>
						<select id="plh_sales" class="form-control" onchange="exPilih()">
							<option value="">SEMUA</option>
							<?php
								foreach ($qSales->result() as $s) { ?>
									<option value="<?= $s->id_sales ?>"><b><?= $s->nm_sales ?></b></option>
								<?php }
							?>
						</select>
					</div>
					<div class="col-md-7"></div>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:12px 0 6px">
					<div class="col-md-2">PILIH</div>
					<div class="col-md-3">
						<select id="ex_pilih" class="form-control select2" onchange="exPilih()">
							<option value="">PILIH</option>
							<option value="TANGGAL">TANGGAL</option>
							<option value="BULAN">BULAN</option>
							<option value="SEMUA">SEMUA</option>
						</select>
					</div>
					<div class="col-md-7"></div>
				</div>
				<div class="ex-tmpl"></div>
				<div class="card-body row" style="font-weight:bold;padding:12px 0 6px">
					<div class="col-md-12">
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_expired"></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card shadow list_piutang" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>LAPORAN PIUTANG</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card-body">
				<div style="margin-bottom:12px">
					<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
							<i class="fa fa-arrow-left"></i> Kembali</b>
					</button>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:12px 0 3px">
					<div class="col-md-1">TAHUN</div>
					<div class="col-md-2">
						<select name="piu_tahun" id="piu_tahun" class="form-contorl select2" onchange="plhTahun()">
							<option value="">PILIH</option>
						</select>
					</div>
					<div class="col-md-9"></div>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:3px 0">
					<div class="col-md-1">BULAN</div>
					<div class="col-md-2">
						<select name="piu_bulan" id="piu_bulan" class="form-contorl select2" disabled>
							<option value="">PILIH</option>
							<option value="ALL">SEMUA</option>
							<option value="01">JANUARI</option>
							<option value="02">FEBRUARI</option>
							<option value="03">MARET</option>
							<option value="04">APRIL</option>
							<option value="05">MEI</option>
							<option value="06">JUNI</option>
							<option value="07">JULI</option>
							<option value="08">AGUSTUS</option>
							<option value="09">SEPTEMBER</option>
							<option value="10">OKTOBER</option>
							<option value="11">NOVEMBER</option>
							<option value="12">DESEMBER</option>
						</select>
					</div>
					<div class="col-md-9"></div>
				</div>
				<div class="card-body row" style="font-weight:bold;padding:3px 0">
					<div class="col-md-1"></div>
					<div class="col-md-2">
						<button type="button" class="btn btn-primary" onclick="listPiutang()"><i class="fas fa-search"></i></button>
					</div>
					<div class="col-md-9"></div>
				</div>
				<div class="card-body row" style="padding:12px 0 6px">
					<div class="col-md-12">
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_piutang"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="card shadow mb-3">
			<div class="row-list">
				<div class="card-header" style="font-family:Cambria;">
					<h3 class="card-title" style="color:#4e73df;"><b><?= $judul ?></b></h3>
					<div class="card-tools">
						<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
							<i class="fas fa-minus"></i></button>
					</div>
				</div>
				<div class="card-body">
					<div class="card-body" style="padding:12px 6px">
						<?php if (in_array($this->session->userdata('username'), ['karina', 'tegar', 'developer'])) { ?>
							<div style="margin-bottom:12px">
								<button type="button" style="margin-bottom:3px" class="btn btn-info btn-sm" onclick="add_data()"><i class="fa fa-plus"></i> <b>TAMBAH DATA</b></button>
								<button type="button" style="margin-bottom:3px" class="btn btn-secondary btn-sm" onclick="open_sj()" title="LIST SURAT JALAN"><i class="fas fa-list"></i> <b>LIST SURAT JALAN</b></button>
								<button type="button" style="margin-bottom:3px" class="btn btn-success btn-sm" onclick="lapInvoice()" title="LAPORAN INVOICE"><i class="fas fa-list"></i> <b>LAPORAN INVOICE</b></button>
								<!-- <button type="button" style="margin-bottom:3px" class="btn btn-dark btn-sm" onclick="updateExpired()" title="UPDATE EXPIRED"><i class="fas fa-sync-alt"></i><b>UPDATE EXPIRED</b></button> -->
								<?php if (in_array($this->session->userdata('level'), ['Admin'])) { ?>
									<!-- <button type="button" style="margin-bottom:3px" class="btn btn-dark btn-sm" onclick="updateInvMutasi()" title="UPDATE TOTAL"><i class="fas fa-sync-alt"></i> </i><b>UPDATE TOTAL</b></button> -->
									<!-- <button type="button" style="margin-bottom:3px" class="btn btn-primary btn-sm" onclick="updateMutasiBayar()" title="UPDATE BAYAR"><i class="fa fa-sync-alt"></i> <b>UPDATE BAYAR</b></button> -->
									<button type="button" style="margin-bottom:3px" class="btn btn-primary btn-sm" onclick="open_akses()" title="OPEN AKSES"><i class="fas fa-key"></i> <b>OPEN AKSES</b></button>
									<button type="button" style="margin-bottom:3px" class="btn btn-danger btn-sm" onclick="open_piutang()" title="LAPORAN PIUTANG"><i class="fas fa-list"></i> <b>LAP PIUTANG</b></button>
									<button type="button" style="margin-bottom:3px" class="btn btn-danger btn-sm" onclick="open_lapExp()" title="LAPORAN EXPIRED"><i class="fa fa-print"></i> <b>LAP EXPIRED</b></button>
								<?php } ?>
							</div>
						<?php } ?>
						<?php if (in_array($this->session->userdata('username'), ['owner', 'bumagda'])) { ?>
							<button type="button" style="margin-bottom:3px" class="btn btn-secondary btn-sm" onclick="open_sj()" title="LIST SURAT JALAN"><i class="fas fa-list"></i> <b>LIST SURAT JALAN</b></button>
							<button type="button" style="margin-bottom:3px" class="btn btn-danger btn-sm" onclick="open_piutang()" title="LAPORAN PIUTANG"><i class="fas fa-list"></i> <b>LAPORAN PIUTANG</b></button>
						<?php } ?>
						<?php 
							$id_sales = $this->session->userdata('id_sales');
							if($id_sales != '' || $id_sales != null) {
						?>
							<div style="margin-bottom:12px">
								<button type="button" style="margin-bottom:3px" class="btn btn-danger btn-sm" onclick="open_piutang()" title="LAPORAN PIUTANG"><i class="fas fa-list"></i> <b>LAPORAN PIUTANG</b></button>
							</div>
						<?php } ?>

						<div class="card-body row" style="padding:8px 0;font-weight:bold">
							<div class="col-md-2" style="padding-bottom:3px">
								<select class="form-control select2" id="rentang_thn" name="rentang_thn" onchange="load_data()">
									<?php
										$thang = date("Y");
										$qThWh = $this->db->query("SELECT YEAR(h.tgl_invoice) AS tahun FROM invoice_header h WHERE h.tgl_invoice LIKE '%$thang%' GROUP BY YEAR(h.tgl_invoice)");
										$qTahun = $this->db->query("SELECT YEAR(h.tgl_invoice) AS tahun FROM invoice_header h GROUP BY YEAR(h.tgl_invoice)");
										if($qThWh->num_rows() != 0){
											foreach ($qTahun->result() as $t) {
												($thang == $t->tahun) ? $xTx = 'selected' : $xTx = '';
												?>
												<option value="<?= $t->tahun ?>" <?= $xTx ?>><b><?= $t->tahun ?></b></option>
											<?php }
										}else{
											foreach ($qTahun->result() as $t) { ?>
												<option value="<?= $t->tahun ?>"><b><?= $t->tahun ?></b></option>
											<?php } ?>
											<option value="<?= $thang ?>" selected><b><?= $thang ?></b></option>
										<?php }
									?>
								</select>
							</div>
							<div class="col-md-2" style="padding-bottom:3px">
								<?php
									$qbulan = $this->db->query("SELECT*FROM m_bulan");
									$bln_tgl = date("d");
									$bln_now = date("m");
								?>
								<select id="rentang_bulan" class="form-control select2" onchange="load_data()">
									<option value="all">-- SEMUA --</option>
									<?php if (!in_array($this->session->userdata('username'), ['owner', 'bumagda'])) {
										foreach ($qbulan->result() as $bln_row) {
											if ($bln_row->id == $bln_now) {
												echo "<option selected value=$bln_row->id><b>$bln_row->bulan</b></option>";
											} else {
												echo "<option value=$bln_row->id><b>$bln_row->bulan</b></option>";
											}
										}
									}else{ ?>
										<?php
											$qbulan2 = $this->db->query("SELECT*FROM m_bulan2");
											foreach ($qbulan2->result() as $bln2) {
												$blnX = (($bln2->rentang == 16) && ((int)$bln_tgl >= 16)) ? (int)$bln_now * 10 : (int)$bln_now;
												($bln2->id == $blnX) ? $sltd = 'selected' : $sltd = ''; ?>
												<option value="<?= $bln2->id ?>|<?= $bln2->ii ?>|<?= $bln2->rentang ?>" <?= $sltd ?>><?= $bln2->bulan ?></option>
											<?php }
									} ?>
								</select>
							</div>
							<?php if($id_sales == '' || $id_sales == null) { ?>
								<div class="col-md-2" style="padding-bottom:3px">
									<select id="type_inv" class="form-control select2" onchange="load_data()">
										<option value="all">-- BOX / ROLL --</option>
										<option value="box">BOX</option>
										<option value="sheet">SHEET</option>
										<option value="roll">ROLL</option>
									</select>
								</div>
								<div class="col-md-3" style="padding-bottom:3px">
									<select id="exp_pilih" class="form-control select2" onchange="load_data()">
										<option value="all">-- BELUM UPLOAD / EXPIRED --</option>
										<option value="blm_bc">BELUM UPLOAD BC</option>
										<option value="blm_faktur">BELUM UPLOAD FAKTUR</option>
										<option value="blm_resi">BELUM UPLOAD RESI</option>
										<option value="blm_inv_terima">BELUM UPLOAD INV TERIMA</option>
										<option value="blm_sj_balik">BELUM UPLOAD SJ BALIK</option>
										<option value="blm_mutasi">BELUM UPLOAD MUTASI</option>
										<option value="exp_bc">EXPIRED BC</option>
										<option value="exp_faktur">EXPIRED FAKTUR</option>
										<option value="exp_resi">EXPIRED RESI</option>
										<option value="exp_inv_terima">EXPIRED INV TERIMA</option>
										<option value="exp_sj_balik">EXPIRED SJ BALIK</option>
										<option value="exp_mutasi">EXPIRED MUTASI</option>
										<option value="exp_not">EXPIRED TIDAK ADA</option>
									</select>
								</div>
							<?php } ?>
							<?php if($id_sales == '' || $id_sales == null) { ?>
								<div class="col-md-3" style="padding-bottom:3px"></div>
							<?php }else{ ?>
								<div class="col-md-8" style="padding-bottom:3px">
									<input type="hidden" id="type_inv" value="box">
									<input type="hidden" id="exp_pilih" value="all">
								</div>
							<?php } ?>
						</div>
						<div style="overflow:auto;white-space:nowrap">
							<table id="datatable" class="table table-bordered table-striped">
								<thead class="color-tabel">
									<tr>
										<th style="padding:12px;text-align:center">#</th>
										<th style="padding:12px;text-align:center">NO. PO</th>
										<th style="padding:12px;text-align:center">TGL</th>
										<th style="padding:12px;text-align:center">JT. TEMPO</th>
										<th style="padding:12px;text-align:center">TOTAL</th>
										<th style="padding:12px;text-align:center">PEMBAYARAN</th>
										<th style="padding:12px;text-align:center">MKT</th>
										<th style="padding:12px;text-align:center">OWNER</th>
										<th style="padding:12px;text-align:center">AKSI</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="card shadow card-mutasi" style="display: none;">
			<div class="card-header" style="font-family:Cambria;">
				<h3 class="card-title" style="color:#4e73df;"><b>INPUT MUTASI</b></h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
						<i class="fas fa-minus"></i></button>
				</div>
			</div>
			<div class="card-body">
				<div style="margin-bottom:12px">
					<div class="back-inv-mut">
						<button type="button" onclick="kembaliList()" class="btn-tambah-produk btn  btn-danger"><b>
								<i class="fa fa-arrow-left"></i> Kembali</b>
						</button>
					</div>
				</div>
				<div style="overflow:auto;white-space:nowrap">
					<div class="tmpl-kop-invoice"></div>
				</div>
				<div style="overflow:auto;white-space:nowrap">
					<div class="tmpl-invoice"></div>
				</div>
				<div style="overflow:auto;white-space:nowrap">
					<div class="tmpl-pay-invoice"></div>
				</div>
			</div>
		</div>
	</section>
</div>

<div class="modal fade" id="modalForm">
	<div class="modal-dialog modal-full">
		<div class="modal-content">
			<div class="card-header" style="font-family:Cambria;">
				<h4 class="card-title" style="color:#4e73df;" id="judul"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card-body">
					<div class="col-md-12">
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Status Invoice</div>
							<div class="col-md-3">
								<select id="modal_cek_inv" name="modal_cek_inv" class="form-control select2" style="width: 100%">
									<option value="baru">BARU</option>
									<option value="revisi">REVISI</option>
								</select>
								<input type="hidden" name="modal_cek_inv2" id="modal_cek_inv2">
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Type</div>
							<div class="col-md-3">
								<input type="hidden" name="modal_jenis" id="modal_jenis" value="invoice">
								<input type="hidden" class="form-control" value="Add" name="modal_status" id="modal_status">
								<input type="hidden" class="form-control" name="modal_id_header" id="modal_id_header">
								<select name="modal_type_po" id="modal_type_po" class="form-control select2" style="width: 100%">
									<option value="">-- PILIH --</option>
									<option value="roll">Roll</option>
									<option value="sheet">Sheet</option>
									<option value="box">Box</option>
								</select>
								<input type="hidden" name="modal_type_po2" id="modal_type_po2">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Tanggal Invoice</div>
							<div class="col-md-3">
								<input type="date" id="modal_tgl_inv" name="modal_tgl_inv" class="form-control" autocomplete="off" placeholder="Tanggal Invoice" onchange="noinv_modal()" readonly>
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Pajak</div>
							<div class="col-md-3">
								<select id="modal_pajak" name="modal_pajak" class="form-control select2" style="width: 100%" onchange="noinv_modal()">
									<option value="">-- PILIH --</option>
									<option value="ppn">PPN 11%</option>
									<option value="ppn_pph">PPN 11% + PPH22</option>
									<option value="nonppn">NON PPN</option>
								</select>
								<input type="hidden" name="modal_pajak2" id="modal_pajak2">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold;display:none" id="modal_ppn_pilihan">
							<div class="col-md-2">Incl / Excl</div>
							<div class="col-md-9">
								<select id="modal_inc_exc" name="modal_inc_exc" class="form-control select2" style="width: 100%" readonly>
									<option value="Include">Include</option>
									<option value="Exclude">Exclude</option>
									<option value="nonppn_inc">Non PPN</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Tanggal SJ</div>
							<div class="col-md-3">
								<input type="date" id="modal_tgl_sj" name="modal_tgl_sj" class="form-control" autocomplete="off" placeholder="Tanggal Surat Jalan" onchange="load_sj_modal()">
								<input type="hidden" name="modal_id_pl_sementara" id="modal_id_pl_sementara" value="">
							</div>
							<div class="col-md-1"></div>
							<div class="col-md-2">Tanggal Jatuh Tempo</div>
							<div class="col-md-3">
								<input type="date" id="modal_tgl_tempo" name="modal_tgl_tempo" class="form-control" autocomplete="off" placeholder="Jatuh Tempo" readonly>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">Customer</div>
							<div class="col-md-9">
								<select class="form-control select2" id="modal_id_pl" name="modal_id_pl" style="width: 100%" autocomplete="off">
								</select>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:1px;font-weight:bold">
							<div class="col-md-2">No Invoice</div>
							<div class="col-md-3">
								<input type="text" class="form-control" name="modal_no_invoice" id="modal_no_invoice" readonly>
							</div>
							<div class="col-md-6"></div>
						</div>
						<hr>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-12" style="font-family:Cambria;color:#4e73df;font-size:25px"><b>DIKIRIM KE</b></div>
						</div>
						<hr>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Kepada</div>
							<div class="col-md-10">
								<input type="hidden" id="modal_id_perusahaan" name="modal_id_perusahaan">
								<input type="text" id="modal_kpd" name="modal_kpd" class="form-control" autocomplete="off" placeholder="Kepada">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Nama Perusahaan</div>
							<div class="col-md-10">
								<input type="text" id="modal_nm_perusahaan" name="modal_nm_perusahaan" class="form-control" autocomplete="off" placeholder="Nama Perusahaan">
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2" style="padding-right:0">Alamat Perusahaan</div>
							<div class="col-md-10">
								<textarea class="form-control" name="modal_alamat_perusahaan" id="modal_alamat_perusahaan" cols="30" rows="5" placeholder="Alamat Perusahaan"></textarea>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2">Pilihan Bank</div>
							<div class="col-md-10">
								<select class="form-control select2" id="modal_bank" name="modal_bank" style="width: 100%" autocomplete="off">
									<option value="BCA_AKB">BCA AKB</option>
									<option value="BCA_SSB">BCA SSB</option>
									<option value="BCA_KSM">BCA KSM</option>
									<option value="BCA_GMB">BCA GMB</option>
									<option value="BCA">BCA</option>
									<option value="BNI">BNI</option>
								</select>
							</div>
						</div>
						<hr>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-2" style="padding-right:0">List Item</div>
							<div class="col-md-10">&nbsp;
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;">
							<div class="col-md-12" style="overflow:auto;white-space:nowrap;" width="100%">
								<table id="modal_datatable_input" class="table table-hover table- table-bordered table-condensed table-scrollable"></table>
							</div>
						</div>
						<div class="card-body row" style="padding-bottom:5px;font-weight:bold">
							<div class="col-md-12">
								<input type="hidden" name="modal_status_inv_owner" id="modal_status_inv_owner">
								<input type="hidden" name="modal_status_inv_admin" id="modal_status_inv_admin">
								<span id="modal_btn_verif"></span>
								<button type="button" class="btn btn-danger" id="modal_btn-print" onclick="Cetak()"><i class="fas fa-print"></i> <b>Print</b></button>
								<button type="button" class="btn btn-danger" data-dismiss="modalForm" onclick="close_modal();"><i class="fa fa-times"></i> <b> Batal</b></button>
							</div>
						</div>
						<br>
						<br>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal_foto">
	<div class="modal-dialog modal-full">
		<div class="modal-content">
			<div class="card-header" style="font-family:Arial;">
				<h4 class="card-title" style="color:#4e73df;" id="judul_file"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<br><br>
			<form role="form" method="post" id="form_foto" enctype="multipart/form-data">
				<div>
					<div class="card-body row" style="padding : 5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-2">No Inv</div>
						<div class="col-md-3">
							<input type="hidden" name="status_modal" id="status_modal" class="form-control" readonly>
							<input type="text" name="no_inv_foto" id="no_inv_foto" class="form-control" readonly>
						</div>
						<div class="col-md-6"></div>
					</div>
					<div id="upload_invd" class="card-body row" style="padding:5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-2">Tgl Inv Diterima</div>
						<div class="col-md-3">
							<input type="date" name="tgl_invd" id="tgl_invd" class="form-control">
						</div>
						<div class="col-md-6"></div>
					</div>
					<div id="upload_blk" class="card-body row" style="padding:5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-2">Tgl Balik</div>
						<div class="col-md-3">
							<input type="date" name="tgl_blk" id="tgl_blk" class="form-control">
						</div>
						<div class="col-md-6"></div>
					</div>
					<div id="upload_no_faktur" class="card-body row" style="padding:5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-2">No. Faktur</div>
						<div class="col-md-3">
							<input type="number" name="no_inv_faktur" id="no_inv_faktur" class="form-control" autocomplete="off" placeholder="0">
						</div>
						<div class="col-md-6"></div>
					</div>
					<div id="upload_file" class="card-body row" style="padding : 5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-2">Upload File</div>
						<div class="col-md-3">
							<div class="col-9">
								<input type="file" name="filefoto" id="filefoto" accept=".jpg,.jpeg,.png,.pdf" onchange="diPilih()">
							</div>
						</div>
						<div class="col-md-1">
							<div>
								<input style="color:#f00;font-style:italic;height: calc(2.25rem + 2px);font-size: 1rem;" type="text" value="* Max 1.5MB" class="input-border-none" autocomplete="off" readonly>
							</div>
						</div>
						<div class="col-md-5"></div>
					</div>
					<div class="card-body row" style="font-weight:bold;padding:0 12px 6px">
						<div class="col-md-3"></div>
						<div class="col-md-9" style="color:#f00;font-size:12px;font-style:italic">
							* .jpg, .jpeg, .png, .pdf
						</div>
					</div>
					<div class="card-body row" style="font-weight:bold;padding:0 5px 6px">
						<div class="col-md-1"></div>
						<div class="col-md-2">Keterangan</div>
						<div class="col-md-9">
							<textarea id="ket_file" class="form-control" style="resize:none" onchange="changeKetFile()" oninput="this.value=this.value.toUpperCase()"></textarea>
						</div>
					</div>
					<div class="card-body row" style="font-weight:bold;padding:0 0 6px">
						<div class="col-md-3"></div>
						<div class="col-md-9">
							<div class="simpan-save"></div>
						</div>
					</div>
					<div class="card-body row" style="padding : 5px;font-weight:bold">
						<div class="col-md-1"></div>
						<div class="col-md-10">
							<div class="detail-inv"></div>
							<span class="help-block"></span>
						</div>
						<div class="col-md-1"></div>
					</div>
					<div class="cekcekcek"></div>
					<br><br>
				</div>
			</form>
		</div>
	</div>
</div>

<div id="mymodal-img" class="modal-img">
	<img class="modal-img-content" id="img01">
</div>

<script type="text/javascript">
	rowNum = 0;
	status = "insert";
	const urlAuth = '<?= $this->session->userdata('level') ?>';
	const urlUser = '<?= $this->session->userdata('username') ?>';
	$(document).ready(function() {
		$('.select2').select2({
			containerCssClass: "wrap",
			placeholder: '--- Pilih ---',
			dropdownAutoWidth: true
		});
		updateExpired()
		load_bank()
		load_data()
	});

	$("#filefoto").change(function() {
		$(".detail-inv").html('')
	});

	function cek_size(input) {
		console.log(input.files[0].size)
	}

	function readURL(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e) {
				$('#div_preview_foto').css("display", "block");
				$('#preview_img').attr('src', e.target.result);
			}
			reader.readAsDataURL(input.files[0]);
		} else {
			$('#div_preview_foto').css("display", "none");
			$('#preview_img').attr('src', '');
		}
	}

	function cetakInvoice() {
		$(".tmpl-kop-invoice").html('')
		$(".tmpl-invoice").html('')
		$(".tmpl-pay-invoice").html('')
		let no_invoice = $("#no_inv_foto").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/Cetak_Invoice') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({
				no_invoice,
				opsi: 'html'
			}),
			success: function(res) {
				data = JSON.parse(res)
				$(".tmpl-kop-invoice").html(data.htmlKop)
				$(".tmpl-invoice").html(data.html)
				$(".tmpl-pay-invoice").html(data.htmlPay)
				swal.close()
			}
		})
	}

	function imgClick(klik) {
		let modal = document.getElementById('mymodal-img')
		let img = document.getElementById(klik)
		let modalImg = document.getElementById("img01")
		img.onclick = function() {
			modal.style.display = "block";
			modalImg.src = this.src;
			modalImg.alt = this.alt;
		}
		modal.onclick = function() {
			img01.className += " out";
			setTimeout(function() {
				modal.style.display = "none";
				img01.className = "modal-img-content";
			}, 400);
		}
	}

	function invInputNominalMutasi(i, opsi = '') {
		let no_invoice = $("#no_inv_foto").val()
		let dit_nominal = $("#dit_nominal" + i).val().split('.').join('')
		let dit_tgl = $("#dit_tgl" + i).val()
		let dit_ket = $("#dit_ket" + i).val()
		$.ajax({
			url: '<?php echo base_url('Logistik/invInputNominalMutasi') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({
				id: i,
				no_invoice,
				dit_nominal,
				dit_tgl,
				dit_ket,
				urlAuth,
				urlUser,
				opsi
			}),
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					toastr.success(`<b>BERHASIL!</b>`)
					cetakInvoice()
				} else {
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	function hpsInvMutasi(id) {
		let no_invoice = $("#no_inv_foto").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/hpsInvMutasi') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({
				id,
				no_invoice
			}),
			success: function(res) {
				data = JSON.parse(res)
				cetakInvoice()
			}
		})
	}

	function cekFile() {
		let mut_tgl = $("#mut_tgl").val()
		let mut_foto = $("#mut_foto").val()
		let mut_nominal = $("#mut_nominal").val()
		if (mut_tgl != '' && mut_foto != '' && mut_nominal != '') {
			$(".save-mutasi").html('<button class="btn btn-primary btn-sm" onclick="uploadMutasi()"><i class="fas fa-save"></i> <b>SIMPAN</b></button>')
		} else {
			$(".save-mutasi").html('')
		}
	}

	function uploadMutasi() {
		var form = $('#mut_mutasi')[0];
		var data = new FormData(form);
		let noinv = $('#no_inv_foto').val()
		$.ajax({
			url: '<?php echo base_url('Logistik/uploadMutasi') ?>',
			type: "POST",
			enctype: 'multipart/form-data',
			data: data,
			contentType: false,
			cache: false,
			timeout: 600000,
			processData: false,
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res) {
				data = JSON.parse(res)
				if (data.file) {
					toastr.success(`<b>${data.msg}</b>`)
					cetakInvoice()
				} else {
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		});
	}

	function open_foto(no_inv, tipe, ket, username) {
		$(".cekcekcek").html('')
		$(".simpan-save").html('')
		$(".detail-inv").html('')
		$("#filefoto").html('')
		$("#tgl_invd").val('')
		$("#tgl_blk").val('')
		$("#no_inv_faktur").val('')
		$("#ket_file").val('')
		$("#no_inv_foto").val(no_inv);
		$('#upload_invd').hide();
		$('#upload_no_faktur').hide();
		$('#upload_blk').hide();
		$('#filefoto').css("display", "block");

		if (ket != 'mutasi') {
			$('#modal_foto').modal('show');
			$('.card-mutasi').hide();
		}

		if (ket == 'bc' && (username == 'karina' || username == 'siska' || username == 'tegar')) {
			$('#upload_file').show();
		} else if (ket == 'faktur' && username == 'siska') {
			$('#upload_no_faktur').show();
			$('#upload_file').show();
		} else if (ket == 'resi' && (username == 'karina' || username == 'tegar')) {
			$('#upload_file').show();
		} else if (ket == 'inv_terima' && (username == 'karina' || username == 'tegar')) {
			$('#upload_invd').show();
			$('#upload_file').show();
		} else if (ket == 'mutasi') {
			$(".row-list").hide()
			$('.card-mutasi').show();
			cetakInvoice()
		} else if (ket == 'sj_balik' && (username == 'karina' || username == 'tegar')) {
			$('#upload_blk').show();
			$('#upload_file').show();
		} else if (ket == 'upload_inv' && (username == 'karina' || username == 'tegar')) {
			$('#upload_file').show();
		} else if (username == 'developer') {
			if (ket == 'faktur') {
				$('#upload_no_faktur').show();
			}
			if (ket == 'inv_terima') {
				$('#upload_invd').show();
			}
			if (ket == 'sj_balik') {
				$('#upload_blk').show();
			}
			$('#upload_file').show();
		} else {
			$('#upload_invd').css("display", "none");
			$('#upload_no_faktur').css("display", "none");
			$('#upload_blk').css("display", "none");
			$('#upload_file').css("display", "none");
		}

		document.getElementById("judul_file").innerHTML = "FILE " + ket.toUpperCase();
		$("#status_modal").val(ket);

		if (ket != 'mutasi') {
			$.ajax({
				url: '<?= base_url('Logistik/get_foto_'); ?>' + ket,
				type: 'POST',
				data: {
					no: no_inv,
					jenis: "invoice_header",
					field: 'no_invoice'
				},
				dataType: "JSON",
			})
			.done(function(data) {
				$('#div_preview_foto').css("display", "block");
				let btnHapHap = ''
				if (username == 'developer') {
					btnHapHap = `<div style="display:flex">
					<div style="margin-right:4px">
						<select id="hps_file_inv" onchange="sHpsFile('${data.header.id}', '${ket}')">
							<option value=""></option>
							<option value="HAPUS">HAPUS</option>
							<option value="DDDDD">UPDATE</option>
						</select>
					</div>
					${data.htmlDtl}
				</div>`;
				} else {
					btnHapHap = data.htmlDtl
				}
				$(".detail-inv").html(btnHapHap)
				if (ket == 'faktur') {
					$("#no_inv_faktur").val(data.header.no_faktur)
				}
				if (ket == 'inv_terima') {
					$("#tgl_invd").val(data.header.inp_inv_terima.substr(0, 10))
				}
				if (ket == 'sj_balik') {
					if (data.header.inp_sj_balik != null && data.header.tgl_sj_blk == null) {
						$("#tgl_blk").val(data.header.inp_sj_balik.substr(0, 10))
					} else if (data.header.inp_sj_balik != null && data.header.tgl_sj_blk != null) {
						$("#tgl_blk").val(data.header.tgl_sj_blk)
					}
				}
				$("#ket_file").val(data.ket)
				if (data.ext != 'pdf') {
					var modal = document.getElementById('mymodal-img');
					var img = document.getElementById('preview_img');
					var modalImg = document.getElementById("img01");
					img.onclick = function() {
						modal.style.display = "block";
						modalImg.src = this.src;
						modalImg.alt = this.alt;
					}
					modal.onclick = function() {
						img01.className += " out";
						setTimeout(function() {
							modal.style.display = "none";
							img01.className = "modal-img-content";
						}, 400);
					}
				}
				// cek
				if (data.header.cekinv == null && data.header.inpinv != null && (username == 'bumagda' || username == 'developer')) {
					$(".cekcekcek").html(`<div class="card-body row" style="font-weight:bold;padding:20px 0 6px">
					<div class="col-md-3"></div>
					<div class="col-md-2">
						<select class="form-control select2" id="invinvinv" onchange="cekInv('lama', '')">
							<option value="">CEK</option>
							<option value="${ket}">OK</option>
						</select>
					</div>
					<div class="col-md-7"></div>
				</div>`)
				} else if (data.header.cekinv != null && (username == 'bumagda' || username == 'developer')) {
					$(".cekcekcek").html(`<div class="card-body row" style="font-weight:bold;padding:20px 5px 6px">
					<div class="col-md-3"></div>
					<div class="col-md-9">
						<span style="font-weight:bold">CEK : ${data.header.cekinv}</span>
					</div>
				</div>`)
				} else {
					$(".cekcekcek").html(``)
				}
				$('.select2').select2()
				$(".modal-open").css({"padding-right": "0"})
			})
		}
	}

	function sHpsFile(id_inv, ket) {
		let hps_file_inv = $('#hps_file_inv').val()
		let no_faktur = $("#no_inv_faktur").val()
		let tgl_blk = $("#tgl_blk").val()
		let tgl_invd = $("#tgl_invd").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/sHpsFile') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({
				hps_file_inv,
				no_faktur,
				tgl_blk,
				tgl_invd,
				id_inv,
				ket
			}),
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					reloadTable()
					toastr.success(`<b>${data.msg}</b>`)
					$('#modal_foto').modal('hide')
					load_bank()
				} else {
					toastr.error(`<b>${data.msg}</b>`)
				}
			}
		})
	}

	function cekInv(opsi, oNoInv) {
		let no_inv = $('#no_inv_foto').val()
		let status_modal = $("#status_modal").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/cekInv') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({
				opsi,
				oNoInv,
				no_inv,
				status_modal
			}),
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					reloadTable()
					toastr.success(`<b>${data.msg}</b>`)
					$('#modal_foto').modal('hide')
					load_bank()
				} else {
					toastr.error(`<b>${data.msg}</b>`)
				}
			}
		})
	}

	function diPilih() {
		$(".simpan-save").html('<button class="btn btn-primary btn-sm" onclick="simpan_file()" ><i class="fas fa-save"></i> <b>SIMPAN</b></button>')
	}


	function simpan_file() {

		var status_modal = $('#status_modal').val();
		var file_data = $('#filefoto').prop('files')[0];
		var form_data = new FormData();
		form_data.append('filefoto', file_data);
		// alert(status_modal)
		var url_ = '<?= base_url(); ?>Logistik/save_' + status_modal;

		var form = $('#form_foto')[0];
		var data = new FormData(form);
		var noinv = $('#no_inv_foto').val();

		$(".simpan-save").html('')

		swal({
			title: 'loading ...',
			allowEscapeKey: false,
			allowOutsideClick: false,
			onOpen: () => {
				swal.showLoading();
			}
		})

		$.ajax({
			url: url_,
			type: "POST",
			enctype: 'multipart/form-data',
			data: data,
			dataType: "JSON",
			contentType: false,
			cache: false,
			timeout: 600000,
			processData: false,
			success: function(data) {
				if (data) {
					reloadTable()
					swal.close();
					$('#filefoto').val('');
					toastr.success(`<b>Berhasil Disimpan</b>`)
					$('#modal_foto').modal('hide');
					load_bank()
					$(".modal-open").css({"padding-right": "0"})
				} else {
					swal.close();
					swal({
						title: "Cek Kembali",
						html: "Gagal Simpan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				$('#filefoto').val('');		
				swal({
					title: "Cek Kembali",
					html: "Terjadi Kesalahan",
					type: "error",
					confirmButtonText: "OK"
				});
				return;
			}
		});

	}

	function changeKetFile() {
		let no_inv = $('#no_inv_foto').val()
		let status_modal = $("#status_modal").val()
		let ket_file = $("#ket_file").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/changeKetFile') ?>',
			type: "POST",
			data: ({
				no_inv,
				status_modal,
				ket_file
			}),
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					reloadTable()
					toastr.success(`<b>${data.msg}</b>`)
					$('#modal_foto').modal('hide')
					load_bank()
				} else {
					toastr.error(`<b>${data.msg}</b>`)
				}
			}
		})
	}

	function cetak_jurnal(ctk) {
		var url = "<?php echo base_url('Logistik/cetak_jurnal'); ?>";
		window.open(url, '_blank');
	}

	function Cetak() {
		no_invoice = $("#no_invoice").val();
		var url = "<?= base_url('Logistik/Cetak_Invoice'); ?>";
		window.open(url + '?no_invoice=' + no_invoice, '_blank');
	}

	function load_data() {

		var blnn = $('#rentang_bulan').val();
		var thnn = $('#rentang_thn').val();
		var type_inv = $('#type_inv').val();
		var exp_pilih = $('#exp_pilih').val();
		var table = $('#datatable').DataTable();

		table.destroy();

		tabel = $('#datatable').DataTable({

			"processing": true,
			"pageLength": true,
			"paging": true,
			"ajax": {
				"url": '<?= base_url(); ?>Logistik/load_data/Invoice',
				"type": "POST",
				data: ({
					blnn,
					thnn,
					type_inv,
					exp_pilih
				}),
				// data  : ({tanggal:tanggal,tanggal_akhir:tanggal_akhir,id_kategori:id_kategori1,id_sub_kategori:id_sub_kategori1}), 
				// success: function(){
				// 	swal.close()
				// }
			},
			"aLengthMenu": [
				[10, 15, 20, 25, -1],
				[10, 15, 20, 25, "Semua"] // change per page values here
			],

			responsive: false,
			"pageLength": 10,
			"language": {
				"emptyTable": "Tidak ada data.."
			}
		});

	}

	function load_bank() {
		option = "";
		$.ajax({
			type: 'POST',
			url: "<?= base_url(); ?>Logistik/load_bank",
			// data       : { idp: pelanggan, kd: '' },
			dataType: 'json',
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data.message == "Success") {
					option = `<option value="">-- Pilih --</option>`;

					$.each(data.data, function(index, val) {
						option += "<option value='" + val.nm_bank + "'>" + val.nm_bank + "</option>";
					});

					$('#bank').html(option);
					swal.close();
				} else {
					option += "<option value=''></option>";
					$('#bank').html(option);
					swal.close();
				}
			}
		});

	}

	function reloadTable() {
		table = $('#datatable').DataTable();
		tabel.ajax.reload(null, false);
	}

	var no_po = ''

	function deleteData(id, no) {
		// let cek = confirm("Apakah Anda Yakin?");
		swal({
			title: "INVOICE",
			html: "<p> Apakah Anda yakin ingin menghapus file ini ?</p><br>" +
				"<strong>" + no + " </strong> ",
			type: "question",
			showCancelButton: true,
			confirmButtonText: '<b>Hapus</b>',
			cancelButtonText: '<b>Batal</b>',
			confirmButtonClass: 'btn btn-success',
			cancelButtonClass: 'btn btn-danger',
			cancelButtonColor: '#d33'
		}).then(() => {

			// if (cek) {
			$.ajax({
				url: '<?= base_url(); ?>Logistik/hapus',
				type: "POST",
				data: ({
					id: id,
					no_inv: no,
					field: 'id',
					jenis: 'invoice'
				}),
				beforeSend: function() {
					swal({
						title: 'loading ...',
						allowEscapeKey: false,
						allowOutsideClick: false,
						onOpen: () => {
							swal.showLoading();
						}
					})
				},
				success: function(data) {
					data2 = JSON.parse(data)
					if(data2){
						swal({
							title: "Data",
							html: "Data Berhasil Di Hapus",
							type: "success",
							confirmButtonText: "OK"
						});
						reloadTable();
					}else{
						swal({
							title: "Data Sudah Masuk Di Tanda Terima!",
							html: "",
							type: "error",
							confirmButtonText: "Close"
						});
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					// toastr.error('Terjadi Kesalahan');
					swal({
						title: "Cek Kembali",
						html: "Terjadi Kesalahan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
			});
			// }

		});


	}

	function close_modal() {
		$('#modalForm').modal('hide');
		reloadTable()
	}

	function add_data() {
		kosong()
		$(".row-input").attr('style', '')
		$(".row-list").attr('style', 'display:none')
		$(".list_lap").attr('style', 'display:none')
		$("#sts_input").val('add');

		$("#btn-simpan").html(`<button type="button" onclick="simpan()" class="btn-tambah-produk btn btn-sm btn-primary"><b><i class="fa fa-save" ></i> Simpan</b> </button>`)
	}

	function open_laporan() {
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".list_lap").attr('style', '')
	}

	function open_sj() {
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".list_sj").attr('style', '')
		listNomerSJ()
	}

	function lapInvoice() {
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".lap_inv").attr('style', '')
	}

	function open_piutang() {
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".list_piutang").attr('style', '')
		$(".tab_piutang").html('')
		$("#piu_tahun").val('')
		$("#piu_bulan").val('').trigger('change').prop("disabled", true)
		chPiuTahun()
	}

	function plhTahun() {
		let tahun = $("#piu_tahun").val()
		// let bulan = $("#piu_bulan").val()
		if(tahun == 'ALL'){
			$("#piu_bulan").val('').trigger('change').prop("disabled", true)
		}else{
			$("#piu_bulan").prop("disabled", false)
		}
	}

	function plhLaporanInvoice() {
		$('.tab_lap_inv').html('')
		let lap_tgl = $('#lap_tgl').val()
		$.ajax({
			url: '<?php echo base_url('Logistik/plhLaporanInvoice') ?>',
			type: "POST",
			data: ({ lap_tgl }),
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				data = JSON.parse(res)
				$('.tab_lap_inv').html(data.html)
				swal.close()
			}
		})
	}

	function chPiuTahun() {
		$("#piu_tahun").html('')
		$.ajax({
			url: '<?php echo base_url('Logistik/chPiuTahun') ?>',
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
				$("#piu_tahun").html(data.html)
			}
		})
	}

	function listPiutang() {
		let tahun = $("#piu_tahun").val()
		let bulan = $("#piu_bulan").val()
		$(".tab_piutang").html('')
		$.ajax({
			url: '<?php echo base_url('Logistik/listPiutang') ?>',
			type: "POST",
			data : ({ tahun, bulan }),
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				$(".tab_piutang").html(res)
				swal.close()
			}
		})
	}

	function accSakti(no_invoice) {
		$.ajax({
			url: '<?php echo base_url('Logistik/accSakti') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			data: ({ no_invoice }),
			success: function(res) {
				toastr.success(`<b>BERHASIL!</b>`)
				listPiutang()
			}
		})
	}

	function btnLatestUpdate() {
		$.ajax({
			url: '<?php echo base_url('Logistik/btnLatestUpdate') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				toastr.success(`<b>BERHASIL!</b>`)
				listPiutang()
			}
		})
	}

	function btnPiuSales(i) {
		$(".tr1").hide()
		$(".tr2").hide()
		$("#ts2").val("")
		$(".ab1").removeClass("btn-warning").addClass("btn-success")
		$(".af1").removeClass("fa-minus").addClass("fa-plus")
		$(".ab2").removeClass("btn-secondary").addClass("btn-info")
		$(".af2").removeClass("fa-minus").addClass("fa-plus")
		let ts1 = $("#ts1").val()
		if (parseInt(ts1) == parseInt(i)) {
			$("#ts1").val("")
		} else {
			$(".b1-" + i).removeClass("btn-success").addClass("btn-warning")
			$(".f1-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts1").val(i)
			$(".t" + i).show()
		}
	}

	function btnPiuCustomer(i) {
		$(".tr2").hide()
		$(".ab2").removeClass("btn-secondary").addClass("btn-info")
		$(".af2").removeClass("fa-minus").addClass("fa-plus")
		let ts2 = $("#ts2").val()
		if (parseInt(ts2) == parseInt(i)) {
			$("#ts2").val("")
		} else {
			$(".b2-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f2-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts2").val(i)
			$(".c" + i).show()
		}
	}

	function open_lapExp() {
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".list_exp").attr('style', '')
	}

	function exPilih() {
		$('.ex-tmpl').html(``)
		$(".tab_expired").html('')
		let ex_pilih = $('#ex_pilih').val()
		if (ex_pilih == 'TANGGAL') {
			$('.ex-tmpl').html(`
				<div class="card-body row" style="font-weight:bold;padding:6px 0">
					<div class="col-md-2"></div>
					<div class="col-md-3">
						<input type="date" id="tgl_expired" class="form-control" onchange="cariLapExpired()">
					</div>
					<div class="col-md-7"></div>
				</div>
			`)
		} else if (ex_pilih == 'BULAN') {
			$('.ex-tmpl').html(`
				<div class="card-body row" style="font-weight:bold;padding:6px 0">
					<div class="col-md-2"></div>
					<div class="col-md-3">
						<input type="month" id="tgl_expired" class="form-control" onchange="cariLapExpired()">
					</div>
					<div class="col-md-7"></div>
				</div>
			`)
		} else {
			$('.ex-tmpl').html(`<input type="hidden" id="tgl_expired" value="">`)
			cariLapExpired()
		}
	}

	function cariLapExpired() {
		$(".tab_expired").html('')
		let plh_sales = $('#plh_sales').val()
		let ex_pilih = $('#ex_pilih').val()
		let tgl_expired = $("#tgl_expired").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/cariLapExpired') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			data: ({ plh_sales, ex_pilih, tgl_expired }),
			success: function(res) {
				data = JSON.parse(res)
				$(".tab_expired").html(data.html)
				swal.close()
			}
		})
	}

	function listNomerSJ() {
		let tahun = $("#ll_tahun").val()
		let pilih = $("#ll_pilih").val()
		let pajak = $("#ll_pajak").val()
		let table = $('#datatable1').DataTable();
		table.destroy();
		tabel = $('#datatable1').DataTable({
			"processing": true,
			"pageLength": true,
			"paging": true,
			"ajax": {
				"url": '<?php echo base_url('Logistik/listNomerSJ') ?>',
				"type": "POST",
				"data": ({
					tahun,
					pilih,
					pajak,
					jenis: "invoice"
				}),
			},
			"aLengthMenu": [
				[5, 10, 50, 100, -1],
				[5, 10, 50, 100, "Semua"]
			],
			responsive: false,
			"pageLength": 25,
			"language": {
				"emptyTable": "TIDAK ADA DATA.."
			},
			// "order": [
			// 	[4, "desc"]
			// ]
		})
		swal.close()
	}

	function kembaliList() {
		kosong()
		reloadTable()
		$(".row-input").attr('style', 'display:none')
		$(".list_lap").attr('style', 'display:none')
		$(".list_sj").attr('style', 'display:none')
		$(".lap_inv").attr('style', 'display:none')
		$(".list_exp").attr('style', 'display:none')
		$(".list_piutang").attr('style', 'display:none')
		$(".list_akses").attr('style', 'display:none')
		$('.axs').html(``)
		$('.tab_lap_inv').html(``)
		$(".card-mutasi").attr('style', 'display:none')
		$("#tgl_expired").val('')
		$("#lap_tgl").val('')
		$('#ex_pilih').val('').trigger('change')
		$('.ex-tmpl').html(``)
		$(".row-list").attr('style', '')
		$("#id_inv").val('')
		$("#no_inv_old").val('')
	}

	// MODAL //
	function open_modal(id, no_invoice) {
		$("#modalForm").modal("show");

		$("#judul").html('<h3> VERIFIKASI OWNER </h3>');

		$.ajax({
			url: '<?= base_url(); ?>Logistik/load_data_1',
			type: "POST",
			data: {
				id: id,
				no: no_invoice,
				jenis: 'invoice'
			},
			dataType: "JSON",
			beforeSend: function() {
				swal({
					title: 'loading data...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data) {
					// header
					$("#modal_type_po").val(data.header.type).trigger('change');
					$("#modal_cek_inv").val(data.header.cek_inv).trigger('change');
					$("#modal_tgl_inv").val(data.header.tgl_invoice);
					$("#modal_tgl_sj").val(data.header.tgl_sj);
					$("#modal_id_inv").val(data.header.id);
					$("#modal_no_inv_old").val(data.header.no_invoice);
					$("#modal_no_invoice").val(data.header.no_invoice);
					$("#modal_id_pl_sementara").val(data.header.id_perusahaan);
					load_sj_modal()

					$("#modal_pajak").val(data.header.pajak).trigger('change');
					$("#modal_bank").val(data.header.bank).trigger('change');
					$("#modal_tgl_tempo").val(data.header.tgl_jatuh_tempo);
					loadTOP()
					$("#modal_id_perusahaan").val(data.header.id_perusahaan);
					$("#modal_kpd").val(data.header.kepada);
					$("#modal_nm_perusahaan").val(data.header.nm_perusahaan);
					$("#modal_alamat_perusahaan").val(data.header.alamat_perusahaan);
					$("#modal_status_inv_owner").val(data.header.acc_owner);
					$("#modal_status_inv_admin").val(data.header.acc_admin);

					if (data.header.acc_owner == 'Y') {
						$("#modal_btn_verif").html(`<button type="button" class="btn btn-success" id="modal_btn_verif" onclick="acc_inv()"><i class="fas fa-lock"></i><b> BATAL VERIFIKASI </b></button>`)
					} else {
						$("#modal_btn_verif").html(`<button type="button" class="btn btn-success" id="modal_btn_verif" onclick="acc_inv()"><i class="fas fa-check"></i><b> VERIFIKASI </b></button>`)
					}

					if (data.header.pajak == 'ppn' || data.header.pajak == 'ppn_pph') {
						$('#modal_ppn_pilihan').show("1000");
						$("#modal_inc_exc").val(data.header.inc_exc).trigger('change');
					} else {
						$('#modal_ppn_pilihan').hide("1000");
					}

					$("#modal_type_po").prop("disabled", true);
					$("#modal_pajak").prop("disabled", true);
					$("#modal_inc_exc").prop("disabled", true);
					$("#modal_id_pl").prop("disabled", true);
					$("#modal_cek_inv").prop("disabled", true);
					$("#modal_tgl_sj").prop("readonly", true);

					$("#modal_type_po2").val(data.header.type);
					$("#modal_cek_inv2").val(data.header.cek_inv);
					$("#modal_pajak2").val(data.header.pajak);

					// detail
					if (data.header.type == 'roll') {
						var list = `<table id="datatable_input" class="table ">
							<thead class="color-tabel">
								<tr>
									<th style="text-align: center" >No</th>
									<th style="text-align: center" >KET</th>
									<th style="text-align: center; padding: 12px 50px" >HARGA</th>
									<th style="text-align: center" >QTY</th>
									<th style="text-align: center; padding: 12px 30px">R. QTY</th>
									<th style="text-align: center" >BERAT</th>
									<th style="text-align: center; padding: 12px 30px" >SESET</th>
									<th style="text-align: center; padding: 12px 30px" >HASIL</th>
								</tr>
							</thead>
							<tbody>`;
						var no = 1;
						$.each(data.detail, function(index, val) {
							list += `<tr>
								<td id="modal_no_urut${no}" name="modal_no_urut[${no}]" style="text-align: center" >${no}
									<input type="hidden" name="modal_nm_ker[${no}]" id="modal_nm_ker${no}" value="${val.nm_ker}">
									<input type="hidden" name="modal_id_inv_detail[${no}]" id="modal_id_inv_detail${no}" value="${val.id}">
									</td>
								<td style="text-align: left" >
									NO SJ : <b> ${val.no_surat} </b> <br>
									NO PO : <b> ${val.no_po} </b> <br>
									GSM : <b> ${val.g_label} </b> <br> 
									ITEM : <b> ${val.width} </b>
									
									<input type="hidden" name="modal_no_surat[${no}]" id="modal_no_surat${no}" value="${val.no_surat}">
									<input type="hidden" id="modal_no_po${no}" name="modal_no_po[${no}]" value="${val.no_po}">
									<input type="hidden" id="modal_g_label${no}" name="modal_g_label[${no}]" value="${val.g_label}">
									<input type="hidden" id="modal_width${no}" name="modal_width[${no}]" value="${val.width}">
								</td>
								<td style="text-align: center" >
									<div class="input-group mb-1">
										<div class="input-group-append">
											<span class="input-group-text"><b>Rp</b>
											</span>
										</div>		
										<input type="text" name="modal_hrg[${no}]" id="modal_hrg${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.harga)}" readonly >
									</div>
								</td>
								<td style="text-align: center" >${val.qty}
									<input type="hidden" id="modal_qty${no}" name="modal_qty[${no}]" value="${val.qty}">
								</td>
								<td style="text-align: center" >${format_angka(val.retur_qty)}
									<input type="hidden" name="modal_retur_qty[${no}]" id="modal_retur_qty${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id)" value="${format_angka(val.retur_qty)}">
								</td>
								<td style="text-align: center" >${format_angka(val.weight)}
									<input type="hidden" id="modal_weight${no}" name="modal_weight[${no}]"  value="${val.weight}">
								</td>
								<td style="text-align: center" >${format_angka(val.seset)}
									<input type="hidden" name="modal_seset[${no}]" id="modal_seset${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" value="${format_angka(val.seset)}" >
								</td>
								<td style="text-align: center" >${format_angka(val.hasil)}
									<input type="hidden" id="modal_hasil${no}" name="modal_hasil[${no}]"  class="form-control" value="${format_angka(val.hasil)}" readonly>
								</td>
							</tr>`;
							no++;
						})
						list += `</tbody></table>`;
					} else {
						var list = `
						<table id="modal_datatable_input" class="table">
							<thead class="color-tabel">
								<tr>
									<th style="text-align: center" >No</th>
									<th style="text-align: center" >Ukuran</th>
									<th style="text-align: center" >Kualitas</th>
									<th style="text-align: center; padding: 12px 50px" >HARGA</th>
									<th style="text-align: center" >QTY</th>
									<th style="text-align: center; padding: 12px 30px">R. QTY</th>
									<th style="text-align: center; padding: 12px 30px" >HASIL</th>
								</tr>
							</thead>
							<tbody>`;
						var no = 1;
						var berat_total = 0;
						$.each(data.detail, function(index, val) {
							if (val.no_po_sj == null || val.no_po_sj == '') {
								no_po = val.no_po
							} else {
								no_po = val.no_po_sj
							}
							list += `<tr>
								<td id="modal_no_urut${no}" name="modal_no_urut[${no}]" style="text-align: center" >${no}
								
									<input type="hidden" name="modal_id_pl_roll[${no}]" id="modal_id_pl_roll${no}" value="${val.id_pl}">
									
									<input type="hidden" name="modal_id_inv_detail[${no}]" id="modal_id_inv_detail${no}" value="${val.id}">
								</td>
								<td style="text-align: left" >
									NO SJ : <b> ${val.no_surat} </b> <br>
									NO PO : <b> ${val.no_po} </b><br>
									ITEM : <b> ${val.id_produk_simcorr} - ${val.nm_ker} </b><br>
									UKURAN : <b> ${val.g_label} </b>
									<input type="hidden" name="modal_no_surat[${no}]" id="modal_no_surat${no}" value="${val.no_surat}">
									<input type="hidden" id="modal_no_po${no}" name="modal_no_po[${no}]" value="${no_po}">
									<input type="hidden" name="modal_item[${no}]" id="modal_item${no}" value="${val.nm_ker}">
									<input type="hidden" id="modal_id_produk_simcorr${no}" name="modal_id_produk_simcorr[${no}]" value="${val.id_produk_simcorr}">
									<input type="hidden" id="modal_ukuran${no}" name="modal_ukuran[${no}]" value="${val.g_label}">
								</td>
								<td style="text-align: center" >${val.kualitas}
									<input type="hidden" id="modal_kualitas${no}" name="modal_kualitas[${no}]" value="${val.kualitas}">
								</td>
								<td style="text-align: center" >
									<div class="input-group mb-1">
										<div class="input-group-append">
											<span class="input-group-text"><b>Rp</b>
											</span>
										</div>		
										<input type="text" name="modal_hrg[${no}]" id="modal_hrg${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.harga)}" readonly>
									</div>
									
								</td>
								<td style="text-align: center" >${format_angka(val.qty)} pcs
									<input type="hidden" id="modal_qty${no}" name="modal_qty[${no}]" onkeyup="ubah_angka(this.value,this.id)" value="${val.qty}">
								</td>
								
								<td style="text-align: center" >${format_angka(val.retur_qty)} pcs
									<input type="hidden" id="modal_retur_qty${no}" name="modal_retur_qty[${no}]" class="form-control" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" value="${format_angka(val.retur_qty)}">
								</td>
								<td style="text-align: center" >${format_angka(val.hasil)} pcs
									<input type="hidden" id="modal_hasil${no}" name="modal_hasil[${no}]"  class="form-control" onkeyup="ubah_angka(this.value,this.id)" value="${format_angka(val.hasil)}" readonly>
								</td>
							</tr>`;
							berat_total += parseInt(val.qty);
							no++;
						})
						list += `<tr>
							<td style="text-align: center" colspan="6">TOTAL</td>
							<td style="text-align: center" >${format_angka(berat_total)}</td>
						</tr>`;
						list += `</tbody></table>`;
					}
					$("#modal_datatable_input").html(list);
				} else {
					swal({
						title: "Cek Kembali",
						html: "Gagal Simpan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				swal({
					title: "Cek Kembali",
					html: "Terjadi Kesalahan",
					type: "error",
					confirmButtonText: "OK"
				});
				return;
			}
		});

	}

	function noinv_modal() {
		var type = $('#modal_type_po').val()
		var tgl_inv = $('#modal_tgl_inv').val()
		var pajak = $('#modal_pajak').val()

		const myArray = tgl_inv.split("-");
		let year = myArray[0];
		let month = myArray[1];
		let day = myArray[2];

		if (type == 'roll') {
			if (pajak == 'nonppn') {
				$('#modal_no_inv_kd').val('B/');
			} else {
				$('#modal_no_inv_kd').val('A/');
			}
		} else {
			if (pajak == 'nonppn') {
				$('#modal_no_inv_kd').val('BB/');
			} else {
				$('#modal_no_inv_kd').val('AA/');
			}
		}
		if (tgl_inv) {
			$('#modal_no_inv_tgl').val('/' + month + '/' + year);
		}
	}

	function load_sj_modal() {
		var tgl_sj = $("#modal_tgl_sj").val()
		var type_po = $("#modal_type_po").val()
		var id_pl_sementara = $("#modal_id_pl_sementara").val()
		var stat = 'edit'
		option = "";
		$.ajax({
			type: 'POST',
			url: "<?= base_url(); ?>Logistik/load_sj",
			dataType: 'json',
			data: {
				tgl_sj,
				type_po,
				stat
			},
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data.message == "Success") {
					option = "<option>--- Pilih ---</option>";
					$.each(data.data, function(index, val) {
						option += `<option value="${val.id_perusahaan}" data-nm="${val.pimpinan}" data-nm_perusahaan="${val.nm_perusahaan}" data-id_perusahaan="${val.id_perusahaan}" data-alamat_perusahaan="${val.alamat_perusahaan}">[ "${val.tgll}" ] - [ "${val.pimpinan}" ] - [ "${val.nm_perusahaan}" ]</option>`;
					});
					$('#modal_id_pl').html(option);
					if (id_pl_sementara != '') {
						$("#modal_id_pl").val(id_pl_sementara).trigger('change');
					}
					swal.close();
				} else {
					option += "<option value=''>Data Kosong</option>";
					$('#modal_id_pl').html(option);
					swal.close();
				}
			}
		});
	}


	function acc_inv(no_invoice, status_owner, opsi = '') {
		var user = "<?= $this->session->userdata('username') ?>"
		var acc_owner = status_owner
		// var acc_admin   = $('#modal_status_inv_admin').val()
		var no_inv = no_invoice

		if (user == 'bumagda' || user == 'developer') {
			acc = acc_owner
		} else {
			acc = acc_owner
		}

		if (acc == 'N') {
			var html = 'VERIFIKASI'
			var icon = '<i class="fas fa-check"></i>'
		} else {
			var html = 'BATAL VERIFIKASI'
			var icon = '<i class="fas fa-lock"></i>'
		}

		swal({
			title: html,
			html: "<p> Apakah Anda yakin ?</p><br>",
			type: "question",
			showCancelButton: true,
			confirmButtonText: '<b>' + icon + ' ' + html + '</b>',
			cancelButtonText: '<b><i class="fas fa-undo"></i> Batal</b>',
			confirmButtonClass: 'btn btn-success',
			cancelButtonClass: 'btn btn-danger',
			confirmButtonColor: '#28a745',
			cancelButtonColor: '#d33'
		}).then(() => {

			$.ajax({
				url: '<?= base_url(); ?>Logistik/prosesData2',
				data: ({
					no_inv: no_inv,
					acc: acc,
					jenis: 'verif_inv'
				}),
				type: "POST",
				beforeSend: function() {
					swal({
						title: 'loading ...',
						allowEscapeKey: false,
						allowOutsideClick: false,
						onOpen: () => {
							swal.showLoading();
						}
					})
				},
				success: function(res) {
					data = JSON.parse(res)
					if (data.data && opsi == 'cek') {
						cetakInvoice()
						toastr.success('<b>DATA BERHASIL DIPROSES</b>');
						swal.close()
					} else if (data.data) {
						reloadTable()
						toastr.success('<b>DATA BERHASIL DIPROSES</b>');
						close_modal()
						load_bank()
					} else {
						toastr.error(`<b>${data.msg}</b>`);
						swal.close()
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					// toastr.error('Terjadi Kesalahan');
					swal({
						title: "Cek Kembali",
						html: "Terjadi Kesalahan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
			});
		});
	}

	// INVOICE ADD //
	function simpan() {
		var cek_inv = $('#cek_inv').val();
		var no_inv_kd = $('#no_inv_kd').val();
		var no_inv = $('#no_inv').val();
		var no_inv_tgl = $('#no_inv_tgl').val();
		var no_inv_ok = no_inv_kd + '' + no_inv + '' + no_inv_tgl;

		swal({
			title: 'loading ...',
			allowEscapeKey: false,
			allowOutsideClick: false,
			onOpen: () => {
				swal.showLoading();
			}
		})

		var tgl_inv = $("#tgl_inv").val();
		var tgl_sj = $("#tgl_sj").val();
		var id_pl = $("#id_pl").val();
		var pajak = $("#pajak").val();
		var tgl_tempo = $("#tgl_tempo").val();
		var bank = $("#bank").val();

		if (tgl_inv == '' || tgl_sj == '' || id_pl == '' || pajak == '' || tgl_tempo == '' || bank == '') {
			swal.close();
			swal({
				title: "Cek Kembali",
				html: "Harap Lengkapi Form Dahulu",
				type: "info",
				confirmButtonText: "OK"
			});
			return;
		}
		var bucket = $('#bucket').val();
		for (var i = 1; i <= bucket - 1; i++) {
			id_produk_simcorr = $("#id_produk_simcorr" + i).val();
			if (id_produk_simcorr == '') {
				swal({
					title: "Cek Kembali",
					html: "Kode ITEM Kosong !, Hubungi IT",
					type: "info",
					confirmButtonText: "OK"
				});
				return;
			}
		}

		$.ajax({
			url: '<?= base_url(); ?>Logistik/Insert_inv',
			type: "POST",
			data: $('#myForm').serialize(),
			dataType: "JSON",
			success: function(data) {
				if (data.status == '1') {
					swal.close();
					swal({
						title: "Data",
						html: "Berhasil Disimpan",
						type: "success"
					});
					kembaliList();
					kosong();
				} else if (data.status == '3') {
					swal.close();
					swal({
						title: "CEK KEMBALI",
						html: "<p><strong>Nomor Invoice</strong></p>" +
							"Sudah di Gunakan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				} else if (data.status == '4') {
					swal.close();
					swal({
						title: "CEK KEMBALI",
						html: "<p><strong>DISCOUNT</strong></p>" +
							"ADA YANG SALAH",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				} else {
					swal.close();
					swal({
						title: "Cek Kembali",
						html: "Gagal Simpan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
				reloadTable();
			},
			error: function(jqXHR, textStatus, errorThrown) {
				swal.close();
				swal({
					title: "Cek Kembali",
					html: "Terjadi Kesalahan",
					type: "error",
					confirmButtonText: "OK"
				});
				return;
			}
		});
	}

	function kosong(c = '') {
		status = 'insert';
		// $("#cek_inv").val("");
		$("#jenis").val("");
		$("#status").val("");
		$("#type_po").val("");
		$("#type_po").html(`<select name="type_po" id="type_po" class="form-control select2" style="width: 100%" onchange="noinv(),no_inv2()">
			<option value="">-- PILIH --</option>
			<option value="roll">Roll</option>
			<option value="sheet">Sheet</option>
			<option value="box">Box</option>
		</select>`);
		$("#tgl_inv").val("");
		$("#tgl_sj").val("");
		$("#tgl_tempo").val("");
		$(".txt-top").html("");
		$("#pajak").val("");
		$("#pajak").html(`<select id="pajak" name="pajak" class="form-control select2" style="width: 100%" onchange="noinv(),no_inv2()">
			<option value="">-- PILIH --</option>
			<option value="ppn">PPN 11%</option>
			<option value="ppn_pph">PPN 11% + PPH22</option>
			<option value="nonppn">NON PPN</option>
		</select>`);
		$("#inc_exc").val("");
		$('#ppn_pilihan').hide("1000");
		$("#id_pl_sementara").val("");
		$("#id_pl").val("");
		$("#id_pl").html(`<select class="form-control select2" id="id_pl" name="id_pl" style="width: 100%" autocomplete="off" onchange="load_cs()" disabled></select>`);
		$("#no_inv_kd").val("");
		$("#no_inv").val("");
		$("#no_inv_tgl").val("");
		$("#id_perusahaan").val("");
		$("#kpd").val("");
		$("#nm_perusahaan").val("");
		$("#alamat_perusahaan").val("");
		// $("#bank").val("");

		$("#id_pelanggan").select2("val", "");
		$('#id_pelanggan').val("").trigger('change');
		$("#id_pelanggan").prop("", false);

		clearRow();
		$("#type_po").prop("disabled", false);
		$("#pajak").prop("disabled", false);
		$("#id_pl").prop("disabled", false);
		$("#btn-search").prop("disabled", false);
		$("#cek_inv").prop("disabled", false);
		$("#tgl_sj").prop("readonly", false);
		$("#btn-simpan").show();

		$(".btn-tambah-produk").show();
	}

	var no_po = ''

	function load_sj() {
		var tgl_sj = $("#tgl_sj").val()
		var type_po = $("#type_po").val()
		var id_pl_sementara = $("#id_pl_sementara").val()
		var stat = $("#sts_input").val();
		$("#id_pl").prop('disabled', false);

		if (type_po == '' || type_po == null) {
			swal.close();
			swal({
				title: "Cek Kembali",
				html: "Harap Pilih <b> Type  </b> Dahulu",
				type: "info",
				confirmButtonText: "OK"
			});
			return;
		}

		option = "";
		$.ajax({
			type: 'POST',
			url: "<?= base_url(); ?>Logistik/load_sj",
			dataType: 'json',
			data: {
				tgl_sj,
				type_po,
				stat
			},
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data.message == "Success") {
					option = "<option>--- Pilih ---</option>";
					$.each(data.data, function(index, val) {
						option += `<option value="${val.id_perusahaan}" data-nm="${val.pimpinan}" data-nm_perusahaan="${val.nm_perusahaan}" data-id_perusahaan="${val.id_perusahaan}" data-alamat_perusahaan="${val.alamat_perusahaan}">[ "${val.tgll}" ] - [ "${val.pimpinan}" ] - [ "${val.nm_perusahaan}" ]</option>`;
					});
					$('#id_pl').html(option);
					if (id_pl_sementara != '') {
						$("#id_pl").val(id_pl_sementara).trigger('change');
					}
					swal.close();
				} else {
					option += "<option value=''>Data Kosong</option>";
					$('#id_pl').html(option);
					swal.close();
				}
			}
		});
	}

	function loadTOP() {
		let tgl_inv = $("#tgl_inv").val()
		let tgl_tempo = $("#tgl_tempo").val()
		$(".txt-top").html("")
		if((tgl_inv && tgl_tempo) && (tgl_tempo >= tgl_inv)) {
			// 2. Ubah string ke objek Date
			let tgl1 = new Date(tgl_inv);
			let tgl2 = new Date(tgl_tempo);
			// Kurangi tanggal (menghasilkan selisih dalam milidetik)
			let selisihMs = tgl2 - tgl1;
			// Konversi milidetik ke hari (1 hari = 1000ms * 60s * 60m * 24j)
			let selisihHari = selisihMs / (1000 * 60 * 60 * 24);
			// Tampilkan hasil (gunakan Math.round agar tidak desimal)
			$(".txt-top").html('TOP '+Math.round(selisihHari)+' HARI')
		}else if((tgl_inv && tgl_tempo) && (tgl_inv > tgl_tempo)){
			$(".txt-top").html('CEK LAGI!')
		}
	}

	function load_cs() {
		var status99 = $("#sts_input").val();
		if (status99 == 'add') {
			var kpd = $('#id_pl option:selected').attr('data-nm');
			var id_perusahaan = $('#id_pl option:selected').attr('data-id_perusahaan');
			var nm_perusahaan = $('#id_pl option:selected').attr('data-nm_perusahaan');
			var alamat_perusahaan = $('#id_pl option:selected').attr('data-alamat_perusahaan');
			$("#id_perusahaan").val(id_perusahaan)
			$("#kpd").val(kpd)
			$("#nm_perusahaan").val(nm_perusahaan)
			$("#alamat_perusahaan").val(alamat_perusahaan)
		}
		if(status == 'insert'){
			show_list_pl()
		}
	}

	function show_list_pl() {
		var id_perusahaan = $('#id_pl option:selected').attr('data-id_perusahaan');
		var tgl_sj = $("#tgl_sj").val()
		var type_po = $("#type_po").val()

		$.ajax({
			url: '<?= base_url('Logistik/list_item'); ?>',
			type: 'POST',
			data: {
				id_perusahaan,
				tgl_sj,
				type_po
			},
			dataType: "JSON",
			beforeSend: function() {
				swal({
					title: 'Ambil Data Surat Jalan...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data.message == "Success") {
					if (type_po == 'roll') {
						var list = `<table id="datatable_input" class="table">
							<thead class="color-tabel">
								<tr>
									<th style="text-align: center" >No</th>
									<th style="text-align: center" >NO SJ</th>
									<th style="text-align: center" >NO PO</th>
									<th style="text-align: center" >GSM</th>
									<th style="text-align: center" >ITEM</th>
									<th style="text-align: center; padding-right: 35px" >EXCLUDE</th>
									<th style="text-align: center; padding-right: 35px" >INCLUDE</th>
									<th style="text-align: center" >QTY</th>
									<th style="text-align: center; padding-right: 10px">R. QTY</th>
									<th style="text-align: center" >BERAT</th>
									<th style="text-align: center; padding-right: 25px" >SESET</th>
									<th style="text-align: center; padding-right: 30px" >HASIL</th>
									<th style="text-align: center" >AKSI</th>
								</tr>
							</thead>
							<tbody>`;
						var no = 1;
						var berat_total = 0;
						var no_po = '';
						$.each(data.data, function(index, val) {
							if (val.no_po_sj == null || val.no_po_sj == '') {
								no_po = val.no_po
							} else {
								no_po = val.no_po_sj
							}
							list += `<tr>
								<td id="no_urut${no}" name="no_urut[${no}]" style="text-align: center" >${no}
									<input type="hidden" name="nm_ker[${no}]" id="nm_ker${no}" value="${val.nm_ker}">
									
									<input type="hidden" name="id_pl_roll[${no}]" id="id_pl_roll${no}" value="${val.id_pl}">
								</td>
								<td style="text-align: center" >${val.no_surat}
									<input type="hidden" name="no_surat[${no}]" id="no_surat${no}" value="${val.no_surat}">
								</td>
								<td style="text-align: center" >${no_po}
									<input type="hidden" id="no_po${no}" name="no_po[${no}]" value="${no_po}">
								</td>
								<td style="text-align: center" >${val.g_label}
									<input type="hidden" id="g_label${no}" name="g_label[${no}]" value="${val.g_label}">
								</td>
								<td style="text-align: center" >${val.width}
									<input type="hidden" id="width${no}" name="width[${no}]" value="${val.width}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="hrg[${no}]" id="hrg${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" >
								</td>
								<td style="text-align: center" >
									<input type="text" name="inc[${no}]" id="inc${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" >
								</td>
								<td style="text-align: center" >${val.qty}
									<input type="hidden" id="qty${no}" name="qty[${no}]" value="${val.qty}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="retur_qty[${no}]" id="retur_qty${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id)">
								</td>
								<td style="text-align: center" >${format_angka(val.weight)}
									<input type="hidden" id="weight${no}" name="weight[${no}]"  value="${val.weight}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="seset[${no}]" id="seset${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" readonly>
								</td>
								<td style="text-align: center" >
									<input type="text" id="hasil${no}" name="hasil[${no}]"  class="form-control" value="${format_angka(val.weight)}" readonly>
								</td>
								<td style="text-align: center" >
									<input type="checkbox" name="aksi[${no}]" id="aksi${no}" class="form-control" value="0" onchange="cek(this.value,this.id)">
								</td>
							</tr>`;
							berat_total += parseInt(val.weight);
							no++;
						})
						list += `<tr>
							<td style="text-align: center" colspan="9">TOTAL</td>
							<td style="text-align: center" >${format_angka(berat_total)}</td>
							<td style="text-align: center" colspan="3">&nbsp;</td>
						</tr>`;
						list += `</tbody></table>`;
					} else {
						var list = `<table id="datatable_input" class="table">
							<thead class="color-tabel">
								<tr>
									<th style="text-align: center" >No</th>
									<th style="text-align: center" >NO SJ</th>
									<th style="text-align: center" >NO PO</th>
									<th style="text-align: center" >ITEM</th>
									<th style="text-align: center" >Ukuran</th>
									<th style="text-align: center" >Kualitas</th>
									<th style="text-align: center; padding-right: 35px" >EXCLUDE</th>
									<th style="text-align: center; padding-right: 35px" >INCLUDE</th>
									<th style="text-align: center" >QTY</th>
									<th style="text-align: center; padding-right: 35px">R. QTY</th>
									<th style="text-align: center; padding-right: 35px" >HASIL</th>
									<th style="text-align: center" >AKSI</th>
								</tr>
							</thead>
							<tbody>`;
						var no = 1;
						var berat_total = 0;
						var no_po = '';
						$.each(data.data, function(index, val) {
							if (val.no_po_sj == null || val.no_po_sj == '') {
								no_po = val.no_po
							} else {
								no_po = val.no_po_sj
							}
							list += `<tr>
								<td id="no_urut${no}" name="no_urut[${no}]" style="text-align: center" >${no}
									<input type="hidden" name="id_pl_roll[${no}]" id="id_pl_roll${no}" value="${val.id_pl}">
								</td>
								<td style="text-align: center" >${val.no_surat}
									<input type="hidden" name="no_surat[${no}]" id="no_surat${no}" value="${val.no_surat}">
								</td>
								<td style="text-align: center" >${no_po}
									<input type="hidden" id="no_po${no}" name="no_po[${no}]" value="${no_po}">
								</td>
								<td style="text-align: center" >${val.id_produk_simcorr} - ${val.item}
									<input type="hidden" id="item${no}" name="item[${no}]" value="${val.item}">
									<input type="hidden" id="id_produk_simcorr${no}" name="id_produk_simcorr[${no}]" value="${val.id_produk_simcorr}">
								</td>
								<td style="text-align: center" >${val.ukuran2}
									<input type="hidden" id="ukuran${no}" name="ukuran[${no}]" value="${val.ukuran2}">
								</td>
								<td style="text-align: center" >${val.kualitas}
									<input type="hidden" id="kualitas${no}" name="kualitas[${no}]" value="${val.kualitas}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="hrg[${no}]" id="hrg${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.exc)}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="inc[${no}]" id="inc${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.inc)}">
								</td>
								<td style="text-align: center" >${format_angka(val.qty)}
									<input type="hidden" id="qty${no}" name="qty[${no}]" value="${val.qty}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="retur_qty[${no}]" id="retur_qty${no}" class="form-control" autocomplete="off" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" readonly>
								</td>
								<td style="text-align: center" >
									<input type="text" id="hasil${no}" name="hasil[${no}]"  class="form-control" value="${format_angka(val.qty)}" readonly>
								</td>
								<td style="text-align: center" >
									<input type="checkbox" name="aksi[${no}]" id="aksi${no}" class="form-control" value="0" onchange="cek(this.value,this.id)">
								</td>
							</tr>`;
							berat_total += parseInt(val.qty);
							no++;
						})
						list += `<tr>
							<td style="text-align: center" colspan="8">TOTAL</td>
							<td style="text-align: center" >${format_angka(berat_total)}</td>
							<td style="text-align: center" colspan="3">&nbsp;
								<input type="hidden" id="bucket" value="${no}"></input>
							</td>
						</tr>`;
						list += `</tbody></table>`;
					}
					$("#datatable_input").html(list);
					swal.close();
				} else {
					swal.close();
				}
			}
		})
	}

	function noinv() {
		var type = $('#type_po').val()
		var tgl_inv = $('#tgl_inv').val()
		var pajak = $('#pajak').val()
		$("#id_pl").prop('disabled', true);

		if (pajak == 'ppn' || pajak == 'ppn_pph') {
			$('#ppn_pilihan').show("1000");
			$("#inc_exc").val('Exclude').trigger('change');
		} else {
			$('#ppn_pilihan').hide("1000");
			$("#inc_exc").val('nonppn_inc').trigger('change');
		}

		const myArray = tgl_inv.split("-");
		let year = myArray[0];
		let month = myArray[1];
		let day = myArray[2];

		if (year == '2023') {
			if (type == 'roll') {
				if (pajak == 'nonppn') {
					$('#no_inv_kd').val('B/');
				} else {
					$('#no_inv_kd').val('A/');
				}
			} else {
				if (pajak == 'nonppn') {
					$('#no_inv_kd').val('BB/');
				} else {
					$('#no_inv_kd').val('AA/');
				}
			}
		} else {
			if (type == 'roll') {
				if (pajak == 'nonppn') {
					$('#no_inv_kd').val('FD/');
				} else {
					$('#no_inv_kd').val('FC/');
				}
			} else {
				if (pajak == 'nonppn') {
					$('#no_inv_kd').val('FB/');
				} else {
					$('#no_inv_kd').val('FA/');
				}
			}
		}

		if (tgl_inv) {
			$('#no_inv_tgl').val('/' + month + '/' + year);
		}
	}

	function no_inv2() {
		var status88 = $("#sts_input").val();
		if (status88 == 'add') {
			var type = $('#type_po').val()
			var pajak = $('#pajak').val()
			var cek_inv = $('#cek_inv').val()
			var tgl_inv = $('#tgl_inv').val()

			if (tgl_inv == '' || tgl_inv == null) {
				th_invoice = <?= date('Y') ?>
			} else {
				const myArray = tgl_inv.split("-")
				var year = myArray[0]
				th_invoice = year
			}
			$.ajax({
				type: 'POST',
				url: "<?= base_url(); ?>Logistik/load_no_inv",
				data: {
					type,
					pajak,
					th_invoice
				},
				dataType: 'json',
				success: function(val) {
					$("#no_inv").val(val)
					if (cek_inv == 'baru') {
						$("#no_inv").prop('readonly', true);
					} else {
						$("#no_inv").prop('readonly', false);
					}
				}
			});
		} else {
		}
	}

	function cek_invoice() {
		var cek_inv = $('#cek_inv').val()
		if (cek_inv == 'baru') {
			$("#no_inv").prop('readonly', true);
		} else {
			$("#no_inv").prop('readonly', false);
		}
	}

	function cek(vall, id) {
		if (vall == 0) {
			$('#' + id).val(1);
		} else {
			$('#' + id).val(0);
		}
	}


	function clearRow() {
		$("#datatable_input").html('');
	}

	function Hitung_price(val, id) {
		var cek = id.substr(0, 3);
		var id2 = id.substr(3, 1);
		var isi = val.split('.').join('');
		if (cek == 'hrg') {
			inc = (isi * 1.11).toFixed(2);
			$('#inc' + id2).val(format_angka_koma(inc));
		} else {
			exc = Math.ceil(isi / 1.11);
			$('#hrg' + id2).val(format_angka(exc));
		}
	}

	function hitung_hasil(val, id) {
		var type = $('#type_po').val()
		if (type == 'roll') {
			var berat = $('#weight' + id).val()
			var seset = val.split('.').join('')
			var hasil = berat - seset
		} else {
			var qty = $('#qty' + id).val()
			var retur = val.split('.').join('')
			var hasil = qty - retur
		}
		$('#hasil' + id).val(format_angka(hasil));
	}

	function edit_data(id, no_invoice) {
		status = 'update';
		$(".row-input").attr('style', '');
		$(".row-list").attr('style', 'display:none');
		$("#sts_input").val('edit');
		$("#btn-simpan").html(`<button type="button" onclick="simpan()" class="btn-tambah-produk btn btn-sm btn-primary"><b><i class="fa fa-save" ></i> Update</b> </button>`)
		$.ajax({
			url: '<?= base_url(); ?>Logistik/load_data_1',
			type: "POST",
			data: {
				id: id,
				no: no_invoice,
				jenis: 'invoice'
			},
			dataType: "JSON",
			beforeSend: function() {
				swal({
					title: 'loading data...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(data) {
				if (data) {
					// header
					$("#type_po").val(data.header.type).trigger('change');
					$("#cek_inv").val(data.header.cek_inv).trigger('change');
					$("#tgl_inv").val(data.header.tgl_invoice);
					$("#tgl_sj").val(data.header.tgl_sj);
					$("#id_inv").val(data.header.id);
					$("#no_inv_old").val(data.header.no_invoice);
					$("#id_pl_sementara").val(data.header.id_perusahaan);
					load_sj()

					$("#pajak").val(data.header.pajak).trigger('change');
					$("#bank").val(data.header.bank).trigger('change');
					$("#tgl_tempo").val(data.header.tgl_jatuh_tempo);
					loadTOP()
					$("#id_perusahaan").val(data.header.id_perusahaan);
					$("#kpd").val(data.header.kepada);
					$("#nm_perusahaan").val(data.header.nm_perusahaan);
					$("#alamat_perusahaan").val(data.header.alamat_perusahaan);

					if (data.header.pajak == 'ppn' || data.header.pajak == 'ppn_pph') {
						$('#ppn_pilihan').show("1000");
						$("#inc_exc").val(data.header.inc_exc).trigger('change');
					} else {
						$('#ppn_pilihan').hide("1000");
					}

					const myArray = data.header.no_invoice.split("/");
					var no_inv_kd = myArray[0] + '/';
					var no_inv = myArray[1];
					var no_inv_tgl = '/' + myArray[2] + '/' + myArray[3];

					$("#no_inv_kd").val(no_inv_kd);
					$("#no_inv").val(no_inv);
					$("#no_inv_tgl").val(no_inv_tgl);

					$("#type_po").prop("disabled", true);
					$("#pajak").prop("disabled", true);
					// $("#inc_exc").prop("disabled", true);
					$("#id_pl").prop("disabled", true);
					$("#btn-search").prop("disabled", true);
					$("#cek_inv").prop("disabled", true);
					$("#tgl_sj").prop("readonly", true);

					$("#type_po2").val(data.header.type);
					$("#cek_inv2").val(data.header.cek_inv);
					$("#pajak2").val(data.header.pajak);

					// detail
					if (data.header.type == 'roll') {
						var list = `
						<table id="datatable_input" class="table ">
						<thead class="color-tabel">
							<tr>
								<th style="text-align: center" >No</th>
								<th style="text-align: center" >NO SJ</th>
								<th style="text-align: center" >NO PO</th>
								<th style="text-align: center" >GSM</th>
								<th style="text-align: center" >ITEM</th>
								<th style="text-align: center; padding-right: 30px" >Exclude</th>
								<th style="text-align: center; padding-right: 30px" >Include</th>
								<th style="text-align: center" >QTY</th>
								<th style="text-align: center; padding-right: 10px">R. QTY</th>
								<th style="text-align: center" >BERAT</th>
								<th style="text-align: center; padding-right: 25px" >SESET</th>
								<th style="text-align: center; padding-right: 30px" >HASIL</th>
								<th style="text-align: center" >AKSI</th>
							</tr>
						</thead>
						<tbody>`;
						var no = 1; let idsc = '';
						(data.header.jml_mutasi == 0 || data.header.jml_mutasi == '0' || data.bayar.jumlah > 0) ? idsc = 'readonly' : idsc = '';
						$.each(data.detail, function(index, val) {
							list += `<tr>
								<td id="no_urut${no}" name="no_urut[${no}]" style="text-align: center" >${no}
									<input type="hidden" name="nm_ker[${no}]" id="nm_ker${no}" value="${val.nm_ker}">
									<input type="hidden" name="id_inv_detail[${no}]" id="id_inv_detail${no}" value="${val.id}">
									</td>
								<td style="text-align: center" >${val.no_surat}
									<input type="hidden" name="no_surat[${no}]" id="no_surat${no}" value="${val.no_surat}">
								</td>
								<td style="text-align: center" >${val.no_po}
									<input type="hidden" id="no_po${no}" name="no_po[${no}]" value="${val.no_po}">
								</td>
								<td style="text-align: center" >${val.g_label}
									<input type="hidden" id="g_label${no}" name="g_label[${no}]" value="${val.g_label}">
								</td>
								<td style="text-align: center" >${val.width}
									<input type="hidden" id="width${no}" name="width[${no}]" value="${val.width}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="hrg[${no}]" id="hrg${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.harga)}" ${idsc}>
								</td>
								<td style="text-align: center" >
									<input type="text" name="inc[${no}]" id="inc${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka_koma(val.include)}" ${idsc}>
								</td>
								<td style="text-align: center" >${val.qty}
									<input type="hidden" id="qty${no}" name="qty[${no}]" value="${val.qty}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="retur_qty[${no}]" id="retur_qty${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id)" value="${format_angka(val.retur_qty)}" ${idsc}>
								</td>
								<td style="text-align: center" >${format_angka(val.weight)}
									<input type="hidden" id="weight${no}" name="weight[${no}]"  value="${val.weight}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="seset[${no}]" id="seset${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" value="${format_angka(val.seset)}" ${idsc}>
								</td>
								<td style="text-align: center" >
									<input type="text" id="hasil${no}" name="hasil[${no}]"  class="form-control" value="${format_angka(val.hasil)}" readonly>
								</td>
								<td style="text-align: center" >
									<input type="checkbox" checked name="aksi[${no}]" id="aksi${no}" class="form-control" value="1" onchange="cek(this.value,this.id)" disabled>
								</td>
							</tr>`;
							no++;
						})
						// discount
						let cci = '';
						(data.header.disc != 0) ? cci = data.header.disc: cci = '';
						list += `<tr>
							<td style="text-align: center" colspan="10"></td>
							<td style="text-align:center">DISCOUNT (%)</td>
							<td style="text-align:center">
								<input type="number" id="disc_input" name="disc_input" class="form-control" value="${cci}" autocomplete="off" placeholder="0" ${idsc}>
							</td>
							<td style="text-align:center"></td>
						</tr>`;
						// potongan
						if(data.potongan != ''){
							list += data.potongan;
						}
						let btnPTT = '';
						(data.header.jml_mutasi == 0 || data.header.jml_mutasi == '0' || data.bayar.jumlah > 0) ? btnPTT = `class="btn btn-sm btn-secondary" disabled` : btnPTT = `class="btn btn-sm btn-success" onclick="addPotonganInv('', 'add')"`;
						list += `<tr>
							<td style="text-align:center" colspan="9"></td>
							<td style="text-align:center" colspan="2">
								<input type="text" id="pot_title" name="pot_title" class="form-control" value="" autocomplete="off" placeholder="POTONGAN">
							</td>
							<td style="text-align:center">
								<input type="text" id="pot_potongan" name="pot_potongan" class="form-control" style="text-align:right" onkeyup="ubah_angka(this.value,this.id)" value="" autocomplete="off" placeholder="0">
							</td>
							<td>
								<input type="hidden" id="pot_id" name="pot_id" value="">
								<button type="button" ${btnPTT}><i class="fas fa-plus"></i></button>
							</td>
						</tr>`;
						list += `</tbody></table>`;
					} else {
						var list = `
						<table id="datatable_input" class="table">
							<thead class="color-tabel">
								<tr>
									<th style="text-align: center" >No</th>
									<th style="text-align: center" >NO SJ</th>
									<th style="text-align: center" >NO PO</th>
									<th style="text-align: center" >ITEM</th>
									<th style="text-align: center" >Ukuran</th>
									<th style="text-align: center" >Kualitas</th>
									<th style="text-align: center; padding-right: 35px" >Exclude</th>
									<th style="text-align: center; padding-right: 40px" >Include</th>
									<th style="text-align: center" >QTY</th>
									<th style="text-align: center; padding-right: 35px">R. QTY</th>
									<th style="text-align: center; padding-right: 40px" >HASIL</th>
									<th style="text-align: center" >AKSI</th>
								</tr>
							</thead>
							<tbody>`;
						var no = 1;
						var berat_total = 0;
						let idsc = '';
						(data.header.jml_mutasi == 0 || data.header.jml_mutasi == '0' || data.bayar.jumlah > 0) ? idsc = 'readonly' : idsc = '';
						$.each(data.detail, function(index, val) {
							if (val.no_po_sj == null || val.no_po_sj == '') {
								no_po = val.no_po
							} else {
								no_po = val.no_po_sj
							}
							list += `<tr>
								<td id="no_urut${no}" name="no_urut[${no}]" style="text-align: center" >${no}
									<input type="hidden" name="disc_cek" id="disc_cek" value="0">
									<input type="hidden" name="id_pl_roll[${no}]" id="id_pl_roll${no}" value="${val.id_pl}">
									<input type="hidden" name="id_inv_detail[${no}]" id="id_inv_detail${no}" value="${val.id}">
								</td>
								<td style="text-align: center" >${val.no_surat}
									<input type="hidden" name="no_surat[${no}]" id="no_surat${no}" value="${val.no_surat}">
								</td>
								<td style="text-align: center" >${no_po}
									<input type="hidden" id="no_po${no}" name="no_po[${no}]" value="${no_po}">
								</td>
								<td style="text-align: center" >${val.id_produk_simcorr} - ${val.nm_ker}
									<input type="hidden" name="item[${no}]" id="item${no}" value="${val.nm_ker}">
									<input type="hidden" id="id_produk_simcorr${no}" name="id_produk_simcorr[${no}]" value="${val.id_produk_simcorr}">
								</td>
								<td style="text-align: center" >${val.g_label}
									<input type="hidden" id="ukuran${no}" name="ukuran[${no}]" value="${val.g_label}">
								</td>
								<td style="text-align: center" >${val.kualitas}
									<input type="hidden" id="kualitas${no}" name="kualitas[${no}]" value="${val.kualitas}">
								</td>
								<td style="text-align: center" >
									<input type="text" name="hrg[${no}]" id="hrg${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka(val.harga)}" ${idsc}>
								</td>
								<td style="text-align: center" >
									<input type="text" name="inc[${no}]" id="inc${no}" class="form-control" onkeyup="ubah_angka(this.value,this.id),Hitung_price(this.value,this.id)" value="${format_angka_koma(val.include)}" ${idsc}>
								</td>
								<td style="text-align: center" >${format_angka(val.qty)}
									<input type="hidden" id="qty${no}" name="qty[${no}]" onkeyup="ubah_angka(this.value,this.id)" value="${val.qty}">
								</td>
								<td style="text-align: center" >
									<input type="text" id="retur_qty${no}" name="retur_qty[${no}]" class="form-control" onkeyup="ubah_angka(this.value,this.id),hitung_hasil(this.value,${no})" value="${format_angka(val.retur_qty)}" ${idsc}>
								</td>
								<td style="text-align: center" >
									<input type="text" id="hasil${no}" name="hasil[${no}]"  class="form-control" onkeyup="ubah_angka(this.value,this.id)" value="${format_angka(val.hasil)}" readonly>
								</td>
								<td style="text-align: center" >
									<input type="checkbox" checked name="aksi[${no}]" id="aksi${no}" class="form-control" value="1" onchange="cek(this.value,this.id)" disabled>
								</td>
							</tr>`;
							berat_total += parseInt(val.qty);
							no++;
						})
						list += `<tr>
							<td style="text-align: center" colspan="8">TOTAL</td>
							<td style="text-align: center" >${format_angka(berat_total)}</td>
							<td style="text-align: center" colspan="3">&nbsp;</td>
						</tr>`;
						// discount
						let cci = '';
						(data.header.disc != 0) ? cci = data.header.disc: cci = '';
						list += `<tr>
							<td style="text-align:center" colspan="9"></td>
							<td style="text-align:center">DISCOUNT (%)</td>
							<td style="text-align:center">
								<input type="number" id="disc_input" name="disc_input" class="form-control" style="text-align:right" value="${cci}" autocomplete="off" placeholder="0" ${idsc}>
							</td>
							<td></td>
						</tr>`;
						// potongan
						if(data.potongan != ''){
							list += data.potongan;
						}
						let btnPTT = '';
						(data.header.jml_mutasi == 0 || data.header.jml_mutasi == '0' || data.bayar.jumlah > 0) ? btnPTT = `class="btn btn-sm btn-secondary" disabled` : btnPTT = `class="btn btn-sm btn-success" onclick="addPotonganInv('', 'add')"`;
						list += `<tr>
							<td style="text-align:center" colspan="8"></td>
							<td style="text-align:center" colspan="2">
								<input type="text" id="pot_title" name="pot_title" class="form-control" value="" autocomplete="off" placeholder="POTONGAN">
							</td>
							<td style="text-align:center">
								<input type="text" id="pot_potongan" name="pot_potongan" class="form-control" style="text-align:right" onkeyup="ubah_angka(this.value,this.id)" value="" autocomplete="off" placeholder="0">
							</td>
							<td>
								<input type="hidden" id="pot_id" name="pot_id" value="">
								<button type="button" ${btnPTT}><i class="fas fa-plus"></i></button>
							</td>
						</tr>`;
						list += `</tbody></table>`;
					}
					$("#datatable_input").html(list);
				} else {
					swal({
						title: "Cek Kembali",
						html: "Gagal Simpan",
						type: "error",
						confirmButtonText: "OK"
					});
					return;
				}
			},
			error: function(jqXHR, textStatus, errorThrown) {
				swal({
					title: "Cek Kembali",
					html: "Terjadi Kesalahan",
					type: "error",
					confirmButtonText: "OK"
				});
				return;
			}
		});
	}

	function addPotonganInv(i, opsi) {
		let id_inv = $("#id_inv").val()
		let no_inv_old = $("#no_inv_old").val()
		let pot_id = $("#pot_id"+i).val()
		let pot_title = $("#pot_title"+i).val()
		let pot_potongan = $("#pot_potongan"+i).val().split('.').join('')
		$.ajax({
			url: '<?php echo base_url('Logistik/addPotonganInv')?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			data: ({ id_inv, no_inv_old, pot_id, pot_title, pot_potongan, opsi }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					edit_data(id_inv, no_inv_old)
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	// INVOICE EDIT END //

	function cek_periode() {
		$cek = $('#priode').val();
		if ($cek == 'custom') {
			$('#list_tgl').show("1000");
		} else {
			$('#list_tgl').hide("1000");
		}
	}

	function cek_type() {
		$cek = $('#pilih_type').val();
		if ($cek == 'box') {
			$('#list_attn').show("1000");
			$('#list_cust').show("1000");
		} else {
			$('#list_attn').hide("1000");
			$('#list_cust').hide("1000");
			$('#byr_attn').val("").trigger('change');;
			$('#plh_cust').val("").trigger('change');;
		}
	}

	function tampil_data_inv() {
		var pilih_type = $("#pilih_type").val()
		var list_attn = $("#list_attn").val()
		var list_cust = $("#list_cust").val()
		var plh_bayar = $("#plh_bayar").val()
		var priode = $("#priode").val()
		var tgl1_inv = $("#tgl1_inv").val()
		var tgl2_inv = $("#tgl2_inv").val()

		$.ajax({
			url: '<?php echo base_url('Logistik/tampil_data_inv') ?>',
			type: "POST",
			data: {
				pilih_type,
				list_attn,
				list_cust,
				plh_bayar,
				priode,
				tgl1_inv,
				tgl2_inv
			},
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				$("#tampil_lap_inv").html(res)
				swal.close()
			}
		})
	}

	function updateExpired() {
		$.ajax({
			url: '<?php echo base_url('Logistik/updateExpired') ?>',
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
			}
		})
	}

	function updateMutasiBayar() {
		$.ajax({
			url: '<?php echo base_url('Logistik/updateMutasiBayar') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				data = JSON.parse(res)
				swal.close()
			}
		})
	}

	function updateInvMutasi() {
		$.ajax({
			url: '<?php echo base_url('Logistik/updateInvMutasi') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					toastr.success(`<b>UPDATE MUTASI BERHASIL!</b>`)
				} else {
					toastr.error(`<b>BELUM BERUNTUNG</b>`)
				}
				swal.close()
			}
		})
	}

	function btnSakti(id_inv, jenis, izin = '', jenisIzin = '') {
		$.ajax({
			url: '<?php echo base_url('Logistik/btnSakti') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'Loading',
					allowEscapeKey: false,
					allowOutsideClick: false,
					onOpen: () => {
						swal.showLoading();
					}
				});
			},
			data: ({
				id_inv,
				jenis,
				izin,
				jenisIzin
			}),
			success: function(res) {
				data = JSON.parse(res)
				if (data.data) {
					reloadTable()
					toastr.success(`<b>BERHASIL!</b>`)
					load_bank()
				}
			}
		})
	}

	function open_akses() {
		$("#cart-akses").load("<?php echo base_url('Logistik/destroyAkses') ?>")
		$(".row-input").attr('style', 'display:none')
		$(".row-list").attr('style', 'display:none')
		$(".list_sj").attr('style', '')
		$(".list_akses").attr('style', '')

		$("#slt_jenis").val('').trigger('change')
		$(".akses_cust").html('')
		$(".akses_sj_inv").html('')
		$(".akses_add").html('')
		$(".akses_list").html('')
		$(".akses_simpan").html('')

		listNomerSJ()
	}

	function loadCustAkses() {
		let jenis = $("#slt_jenis").val()
		$(".axs_pilih").hide()
		$(".akses_cust").html('')
		$(".akses_sj_inv").html('')
		$(".akses_add").html('')
		$(".akses_simpan").html('')
		$.ajax({
			url: '<?php echo base_url('Logistik/loadCustAkses') ?>',
			type: "POST",
			data: ({ jenis }),
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey    : false,
					allowOutsideClick : false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res) {
				data = JSON.parse(res)
				$(".akses_cust").html(data.htmlCust)
				$('.select2').select2()
				swal.close()
			}
		})
	}

	function loadSJInvAkses() {
		$(".akses_sj_inv").html('')
		$(".axs_pilih").hide()
		$(".akses_add").html('')
		let jenis = $("#slt_jenis").val()
		let axs_cust = $("#axs_cust").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/loadSJInvAkses') ?>',
			type: "POST",
			data: ({ jenis, axs_cust, opsi: '' }),
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey    : false,
					allowOutsideClick : false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res) {
				data = JSON.parse(res)
				$(".akses_sj_inv").html(data.htmlSJInv)
				$('.select2').select2()
				swal.close()
			}
		})
	}

	function btnCartAkses() {
		$(".akses_add").html('')
		let slt_pilih = $("#slt_pilih").val()
		let id_pelanggan = $("#axs_cust").val()
		let id_invoice = $("#axs_inv").val()
		if(id_pelanggan != '' && id_invoice != ''){
			$(".axs_pilih").show()
			if(slt_pilih != ''){
				$(".akses_add").html(`
					<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
						<div class="col-md-2"></div>
						<div class="col-md-10">
							<button type="button" class="btn btn-sm btn-success" style="font-weight:bold" onclick="addCartAkses()"><i class="fas fa-plus"></i> ADD</button>
						</div>
					</div>
				`)
			}else{
				$(".akses_add").html('')
			}
		}else{
			$(".axs_pilih").hide()
			$(".akses_add").html('')
		}
	}

	function addCartAkses() {
		let jenis = $("#slt_jenis").val()
		let slt_pilih = $("#slt_pilih").val()
		let id_pelanggan = $("#axs_cust").val()
		let id_invoice = $("#axs_inv").val()
		$.ajax({
			url: '<?php echo base_url('Logistik/addCartAkses') ?>',
			type: "POST",
			data: ({ jenis, slt_pilih, id_pelanggan, id_invoice }),
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey    : false,
					allowOutsideClick : false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res) {
				data = JSON.parse(res)
				if(data.data){
					listCartAkses()
				}else{
					toastr.error(`<b>${data.isi}</b>`)
					swal.close()
				}
			}
		})
	}

	function hapusCartAkses(rowid){
		$.ajax({
			url: '<?php echo base_url('Logistik/hapusCartAkses')?>',
			type: "POST",
			data: ({ rowid }),
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey    : false,
					allowOutsideClick : false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res){
				listCartAkses()
			}
		})
	}

	function listCartAkses() {
		$(".akses_list").html('')
		$.ajax({
			url: '<?php echo base_url('Logistik/listCartAkses') ?>',
			type: "POST",
			data: ({
				opsi: ""
			}),
			success: function(res) {
				data = JSON.parse(res)
				$(".akses_list").html(data.html)
				if(data.simpan){
					$(".akses_simpan").html(`<button type="button" class="btn btn-sm btn-primary" style="font-weight:bold" onclick="simpanAkses()"><i class="fas fa-save"></i> SIMPAN</button>`);
				}else{
					$(".akses_simpan").html('');
				}
				swal.close()
			}
		})
	}

	function simpanAkses() {
		$(".akses_simpan").html('')
		$.ajax({
			url: '<?php echo base_url('Logistik/simpanAkses') ?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey    : false,
					allowOutsideClick : false,
					onOpen: () => {
						swal.showLoading();
					}
				})
			},
			success: function(res) {
				data = JSON.parse(res)
				toastr.success(`<b>BERHASIL!</b>`)
				open_akses()
			}
		})
	}
</script>
