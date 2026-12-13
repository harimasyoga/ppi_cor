<div class="content-wrapper">
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6"></div>
			</div>
		</div>
	</section>

	<style>
		/* Chrome, Safari, Edge, Opera */
		input::-webkit-outer-spin-button,
		input::-webkit-inner-spin-button {
			-webkit-appearance: none;
			margin: 0;
		}
	</style>

	<?php if(!in_array($this->session->userdata('level'), ['AP', 'ASP', 'Gudang', 'Pengiriman'])){ ?>
		<section class="content">
			<div class="container-fluid">
				<div class="card card-secondary card-outline">
					<div class="card-header" style="padding:12px">
						<h3 class="card-title" style="font-weight:bold;font-size:18px">LAPORAN OUTSTANDING PO</h3>
					</div>
					<div class="card-body" style="padding:12px 6px 0">
						<div style="display:flex">
							<div class="btn-lgs" style="padding-right:5px">
								<button type="button" class="btn btn-primary btn-sm" onclick="lapOSGenStok()" title="LOAD GENERAL STOK"><i class="fas fa-spinner"></i>&nbsp&nbsp<b>GENERAL STOK</b></button>
							</div>
							<div class="btn-lgd">
								<button type="button" class="btn btn-primary btn-sm" onclick="lapOSDefisit()" title="LOAD DEFISIT PLAN DELIVERY"><i class="fas fa-spinner"></i>&nbsp&nbsp<b>DEFISIT PLAN DELIVERY</b></button>
							</div>
						</div>
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_general"></div>
						</div>
					</div>
					<div class="card-body" style="padding:12px 6px 0">
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_laporan"></div>
						</div>
					</div>
					<div class="card-body" style="padding:12px 6px">
						<div style="overflow:auto;white-space:nowrap">
							<div class="tab_defisit"></div>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php } ?>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-4">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">PILIH</h3>
						</div>
						<div class="card-body row" style="padding:12px 6px 6px">
							<div class="col-md-12">
								<select class="form-control select2" id="cust_list_lap">
									<?php
										$id_sales = $this->session->userdata('id_sales');
										if($id_sales == "" || $id_sales == null){
											$query = $this->db->query("SELECT*FROM m_pelanggan ORDER BY nm_pelanggan");
										}else{
											$query = $this->db->query("SELECT*FROM m_pelanggan WHERE id_sales='$id_sales' ORDER BY nm_pelanggan");
										}
										$html ='';
										$html .='<option value="">SEMUA</option>';
										foreach($query->result() as $r){
											if($r->attn == "-" || $r->attn == ""){
												$attn = '';
											}else{
												$attn = ' | '.$r->attn;
											}
											$html .='<option value="'.$r->id_pelanggan.'">'.$r->nm_pelanggan.''.$attn.'</option>';
										}
										echo $html
									?>
								</select>
							</div>
						</div>
						<div class="card-body row" style="padding:0 6px 6px">
							<div class="col-md-5">
								<input type="date" id="tgl1" class="form-control" style="margin-bottom:6px" value="<?= date("Y-m-d")?>">
							</div>
							<div class="col-md-5">
								<input type="date" id="tgl2" class="form-control" style="margin-bottom:6px" value="<?= date("Y-m-d")?>">
							</div>
							<div class="col-md-2">
								<button type="button" class="btn btn-primary" onclick="cariListLaporan()"><i class="fas fa-search"></i></button>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-8">
					<div class="card card-info card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">LIST LAPORAN PENGIRIMAN <span class="span-tanggal"></span></h3>
						</div>
						<div class="card-body row" style="padding:6px 7px">
							<div class="col-md-12">
								<div id="list-laporan">
									PILIH TANGGAL
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">LIST OUTSTANDING PO</h3>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:12px 6px 6px">
							<div class="col-md-2">TAHUN</div>
							<div class="col-md-2">
								<select class="form-control select2" id="tahun" onchange="plhOS()">
									<?php 
										$thang = date("Y");
										$qThWh = $this->db->query("SELECT YEAR(p.tgl_po) AS tahun FROM trs_po p WHERE p.tgl_po LIKE '%$thang%' GROUP BY YEAR(p.tgl_po)");
										$qTahun = $this->db->query("SELECT YEAR(p.tgl_po) AS tahun FROM trs_po p GROUP BY YEAR(p.tgl_po)");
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
							<div class="col-md-8"></div>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
							<div class="col-md-2">CUSTOMER</div>
							<div class="col-md-10">
								<select class="form-control select2" id="pelanggan" onchange="plhOS()">
									<?php
										$id_sales = $this->session->userdata('id_sales');
										if($id_sales == "" || $id_sales == null){
											$query = $this->db->query("SELECT*FROM m_pelanggan ORDER BY nm_pelanggan");
										}else{
											$query = $this->db->query("SELECT*FROM m_pelanggan WHERE id_sales='$id_sales' ORDER BY nm_pelanggan");
										}
										$html ='';
										$html .='<option value="">PILIH</option>';
										foreach($query->result() as $r){
											if($r->attn == "-" || $r->attn == ""){
												$attn = '';
											}else{
												$attn = ' | '.$r->attn;
											}
											$html .='<option value="'.$r->id_pelanggan.'">'.$r->nm_pelanggan.''.$attn.'</option>';
										}
										echo $html
									?>
								</select>
							</div>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
							<div class="col-md-2">NO. PO</div>
							<div class="col-md-10">
								<select class="form-control select2" id="no_po" onchange="plhOS()">
									<option value="">PILIH</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:0 6px 6px;<?= (in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User', 'Marketing', 'Keuangan1'])) ? '' : 'display:none'; ?>">
							<div class="col-md-2">STATUS PO</div>
							<div class="col-md-10">
								<select class="form-control select2" id="sts" onchange="plhOS()">
									<option value="">PILIH</option>
									<option value="OPEN">OPEN</option>
									<option value="CLOSE">CLOSE</option>
									<option value="SEMUA">SEMUA</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:0 6px 6px;<?= (in_array($this->session->userdata('level'), ['Admin', 'Admin2', 'User', 'Marketing', 'Keuangan1'])) ? '' : 'display:none'; ?>">
							<div class="col-md-2">STATUS PENGIRIMAN</div>
							<div class="col-md-10">
								<select class="form-control select2" id="opsi" onchange="plhOS()">
									<option value="">PILIH</option>
									<option value="OPEN">OPEN</option>
									<option value="CLOSE">CLOSE</option>
									<option value="SEMUA">SEMUA</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="font-weight:bold;padding:0 6px 6px">
							<div class="col-md-2">RINCIAN</div>
							<div class="col-md-10">
								<select class="form-control select2" id="rincian" onchange="plhOS()">
									<option value="LIST">LIST</option>
									<option value="REKAP">REKAP</option>
								</select>
							</div>
						</div>
						<div class="card-body row" style="padding:0 6px 6px">
							<div class="col-md-12">
								<div style="overflow:auto;white-space:nowrap">
									<div class="tampil-list-os"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<div class="modal fade" id="modalGDCor">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" style="font-weight:bold">RINCIAN STOK GUDANG</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="padding:20px 12px">
				<div style="overflow:auto;white-space:nowrap">
					<div id="modal-gudang"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	const urlAuth = '<?= $this->session->userdata('level')?>';
	const urlUser = '<?= $this->session->userdata('username')?>';
	const urlLvl = ['AP', 'ASP', 'Gudang', 'Pengiriman'];

	$(document).ready(function() {
		$(".select2").select2()
		if(!urlLvl.includes(urlAuth)){
			lapOSperSales()
		}
	});

	function rincianGDCor(id_pelanggan, opsi){
		$("#modal-gudang").html(`. . .`)
		$("#modalGDCor").modal("show")
		$.ajax({
			url: '<?php echo base_url('Laporan/rincianGDCor') ?>',
			data: ({ id_pelanggan, opsi }),
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
				$("#modal-gudang").html(data.html)
				$(".modal-open").css({"padding-right": "0"})
			}
		})
	}

	function lapOSDefisit() {
		$(".tab_defisit").html('')
		$.ajax({
			url: '<?php echo base_url('Laporan/lapOSDefisit') ?>',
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
				$(".tab_defisit").html(data.html)
				if(data.html != ''){
					$(".btn-lgd").html('<button type="button" class="btn btn-danger btn-sm" onclick="closeOSDefisit()" title="CLOSE"><i class="fas fa-times"></i>&nbsp&nbsp<b>DEFISIT PLAN DELIVERY</b></button>')
					swal.close()
				}
			}
		})
	}

	function closeOSDefisit(){
		$(".tab_defisit").html('')
		$(".btn-lgd").html('<button type="button" class="btn btn-primary btn-sm" onclick="lapOSDefisit()" title="LOAD DEFISIT PLAN DELIVERY"><i class="fas fa-spinner"></i>&nbsp&nbsp<b>DEFISIT PLAN DELIVERY</b></button>')
	}

	function closeOSGenStok(){
		$(".tab_general").html('')
		$(".btn-lgs").html('<button type="button" class="btn btn-primary btn-sm" onclick="lapOSGenStok()" title="LOAD GENERAL STOK"><i class="fas fa-spinner"></i>&nbsp&nbsp<b>GENERAL STOK</b></button>')
	}

	function lapOSGenStok() {
		$(".tab_general").html('')
		$.ajax({
			url: '<?php echo base_url('Laporan/lapOSGenStok') ?>',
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
				$(".tab_general").html(data.html)
				if(data.html != ''){
					$(".btn-lgs").html('<button type="button" class="btn btn-danger btn-sm" onclick="closeOSGenStok()" title="CLOSE"><i class="fas fa-times"></i>&nbsp&nbsp<b>GENERAL STOK</b></button>')
					swal.close()
				}
			}
		})
	}

	function lapOSperSales() {
		$(".tab_laporan").html('')
		$.ajax({
			url: '<?php echo base_url('Laporan/lapOSperSales') ?>',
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
				$(".tab_laporan").html(data.html)
				swal.close()
			}
		})
	}

	function btnPiuSales(i) {
		$(".tr1").hide()
		$(".tr2").hide()
		$(".tr3").hide()
		$("#ts2").val("")
		$(".ab1").removeClass("btn-warning").addClass("btn-success")
		$(".af1").removeClass("fa-minus").addClass("fa-plus")
		$(".ab2").removeClass("btn-secondary").addClass("btn-info")
		$(".af2").removeClass("fa-minus").addClass("fa-plus")
		$(".ab3").removeClass("btn-secondary").addClass("btn-info")
		$(".af3").removeClass("fa-minus").addClass("fa-plus")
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
		$(".tr3").hide()
		$(".ab2").removeClass("btn-secondary").addClass("btn-info")
		$(".af2").removeClass("fa-minus").addClass("fa-plus")
		$(".ab3").removeClass("btn-secondary").addClass("btn-info")
		$(".af3").removeClass("fa-minus").addClass("fa-plus")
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

	function btnPiuProduk(i) {
		$(".tr3").hide()
		$(".ab3").removeClass("btn-secondary").addClass("btn-info")
		$(".af3").removeClass("fa-minus").addClass("fa-plus")
		let ts3 = $("#ts3").val()
		if (parseInt(ts3) == parseInt(i)) {
			$("#ts3").val("")
		} else {
			$(".b3-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f3-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts3").val(i)
			$(".n" + i).show()
		}
	}

	function btnPiuSales2(i) {
		$(".tr11").hide()
		$(".tr22").hide()
		$(".tr33").hide()
		$("#ts22").val("")
		$(".ab11").removeClass("btn-warning").addClass("btn-success")
		$(".af11").removeClass("fa-minus").addClass("fa-plus")
		$(".ab22").removeClass("btn-secondary").addClass("btn-info")
		$(".af22").removeClass("fa-minus").addClass("fa-plus")
		$(".ab33").removeClass("btn-secondary").addClass("btn-info")
		$(".af33").removeClass("fa-minus").addClass("fa-plus")
		let ts1 = $("#ts11").val()
		if (ts1 == i) {
			$("#ts11").val("")
		} else {
			$(".b11-" + i).removeClass("btn-success").addClass("btn-warning")
			$(".f11-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts11").val(i)
			$(".t11" + i).show()
		}
	}

	function btnPiuCustomer2(i) {
		$(".tr22").hide()
		$(".tr33").hide()
		$(".ab22").removeClass("btn-secondary").addClass("btn-info")
		$(".af22").removeClass("fa-minus").addClass("fa-plus")
		$(".ab33").removeClass("btn-secondary").addClass("btn-info")
		$(".af33").removeClass("fa-minus").addClass("fa-plus")
		let ts2 = $("#ts22").val()
		if (ts2 == i) {
			$("#ts22").val("")
		} else {
			$(".b22-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f22-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts22").val(i)
			$(".c22" + i).show()
		}
	}

	function btnPiuProduk2(i) {
		$(".tr33").hide()
		$(".ab33").removeClass("btn-secondary").addClass("btn-info")
		$(".af33").removeClass("fa-minus").addClass("fa-plus")
		let ts3 = $("#ts33").val()
		if (ts3 == i) {
			$("#ts33").val("")
		} else {
			$(".b33-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f33-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts33").val(i)
			$(".n33" + i).show()
		}
	}

	function btnP1(i) {
		$(".tr111").hide()
		$(".tr222").hide()
		$(".tr333").hide()
		$(".tr444").hide()
		$("#ts222").val("")
		$(".ab111").removeClass("btn-warning").addClass("btn-success")
		$(".af111").removeClass("fa-minus").addClass("fa-plus")
		$(".ab222").removeClass("btn-secondary").addClass("btn-info")
		$(".af222").removeClass("fa-minus").addClass("fa-plus")
		$(".ab333").removeClass("btn-secondary").addClass("btn-info")
		$(".af333").removeClass("fa-minus").addClass("fa-plus")
		let ts1 = $("#ts111").val()
		if (ts1 == i) {
			$("#ts111").val("")
		} else {
			$(".b111-" + i).removeClass("btn-success").addClass("btn-warning")
			$(".f111-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts111").val(i)
			$(".t111" + i).show()
		}
	}

	function btnP2(i) {
		$(".tr222").hide()
		$(".tr333").hide()
		$(".tr444").hide()
		$(".ab222").removeClass("btn-secondary").addClass("btn-info")
		$(".af222").removeClass("fa-minus").addClass("fa-plus")
		$(".ab333").removeClass("btn-secondary").addClass("btn-info")
		$(".af333").removeClass("fa-minus").addClass("fa-plus")
		$(".ab444").removeClass("btn-secondary").addClass("btn-info")
		$(".af444").removeClass("fa-minus").addClass("fa-plus")
		let ts2 = $("#ts222").val()
		if (ts2 == i) {
			$("#ts222").val("")
		} else {
			$(".b222-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f222-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts222").val(i)
			$(".c222" + i).show()
		}
	}

	function btnP3(i) {
		$(".tr333").hide()
		$(".tr444").hide()
		$(".ab333").removeClass("btn-secondary").addClass("btn-info")
		$(".af333").removeClass("fa-minus").addClass("fa-plus")
		$(".ab444").removeClass("btn-secondary").addClass("btn-info")
		$(".af444").removeClass("fa-minus").addClass("fa-plus")
		let ts3 = $("#ts333").val()
		if (ts3 == i) {
			$("#ts333").val("")
		} else {
			$(".b333-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f333-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts333").val(i)
			$(".n333" + i).show()
		}
	}

	function btnP4(i) {
		$(".tr444").hide()
		$(".ab444").removeClass("btn-secondary").addClass("btn-info")
		$(".af444").removeClass("fa-minus").addClass("fa-plus")
		let ts3 = $("#ts444").val()
		if (ts3 == i) {
			$("#ts444").val("")
		} else {
			$(".b444-" + i).removeClass("btn-info").addClass("btn-secondary")
			$(".f444-" + i).removeClass("fa-plus").addClass("fa-minus")
			$("#ts444").val(i)
			$(".p444" + i).show()
		}
	}

	function cariListLaporan(){
		let id_pelanggan = $("#cust_list_lap").val()
		let tgl1 = $("#tgl1").val()
		let tgl2 = $("#tgl2").val()
		$.ajax({
			url: '<?php echo base_url('Laporan/cariListLaporan')?>',
			type: "POST",
			data: ({
				id_pelanggan, tgl1, tgl2
			}),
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
			success: function(res){
				data = JSON.parse(res)
				$("#list-laporan").html(data.html)
				swal.close()
			}
		})
	}

	function plhOS()
	{
		$(".tampil-list-os").html('')
		let tahun = $("#tahun").val()
		let pelanggan = $("#pelanggan").val()
		let no_po = $("#no_po").val()
		let rincian = $("#rincian").val()
		let opsi = $("#opsi").val()
		let sts = $("#sts").val()
		$.ajax({
			url: '<?php echo base_url('Laporan/plhOS')?>',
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
				tahun, pelanggan, no_po, rincian, opsi, sts
			}),
			success: function(res){
				data = JSON.parse(res)
				if(no_po == ""){
					$("#no_po").html(data.htmlPO)
				}
				$(".tampil-list-os").html(data.html)
				swal.close()
			}
		})
	}

	function closePengiriman(id_po, opsi)
	{
		$.ajax({
			url: '<?php echo base_url('Laporan/closePengiriman')?>',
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
				id_po, opsi
			}),
			success: function(res){
				data = JSON.parse(res)
				plhOS()
				swal.close()
			}
		})
	}

	function returKiriman(ii)
	{
		let h_tr = $("#h_tr").val()
		if(parseInt(h_tr) == parseInt(ii)){
			$("#h_tr").val("")
			$(".tr").hide()
		}else{
			$("#h_tr").val(ii)
			$(".tr").hide()
			$(".tampilkantr-"+ii).show()
		}
	}

	function addReturKiriman(ii)
	{
		let h_tot_muat = $("#h_tot_muat_"+ii).val()
		let h_tgl = $("#h_tgl_"+ii).val()
		let h_id_pelanggan = $("#h_id_pelanggan_"+ii).val()
		let h_id_produk = $("#h_id_produk_"+ii).val()
		let h_kode_po = $("#h_kode_po_"+ii).val()
		let h_urut = $("#h_urut_"+ii).val()
		let h_no_surat = $("#h_no_surat_"+ii).val()
		let h_plat = $("#h_plat_"+ii).val()
		let rtr_tgl = $("#rtr_tgl_"+ii).val()
		let rtr_ket = $("#rtr_ket_"+ii).val()
		let rtr_jumlah = $("#rtr_jumlah_"+ii).val()
		$.ajax({
			url: '<?php echo base_url('Laporan/addReturKiriman')?>',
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
				h_tot_muat, h_tgl, h_id_pelanggan, h_id_produk, h_kode_po, h_urut, h_no_surat, h_plat, rtr_tgl, rtr_ket, rtr_jumlah
			}),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					toastr.success(`<b>${data.msg}</b>`)
					plhOS()
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	function deleteReturkiriman(id)
	{
		$.ajax({
			url: '<?php echo base_url('Laporan/deleteReturkiriman')?>',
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
				id
			}),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					plhOS()
				}
			}
		})
	}

	function addGudangLap(id, opsi)
	{
		$.ajax({
			url: '<?php echo base_url('Laporan/addGudangLap')?>',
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
				id, opsi
			}),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					plhOS()
				}
			}
		})
	}
</script>
