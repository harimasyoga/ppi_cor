<div class="content-wrapper">
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
			<div class="col-sm-6" style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;" >
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right"></ol>
			</div>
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

		.day-of-week, .date-grid {
			display: grid;
			grid-template-columns: repeat(7, 1fr);
		}

		.btn2:focus, .btn2:active {
			background-color: transparent;
			outline: none;
			box-shadow: none;
		}

		.ds-link {
			position: absolute;
			top: 0;
			right: 0;
			bottom: 0;
			left: 0
		}

		.pr-inp-kosong {
			background: none;
			text-align: center;
			border: 0;
			padding: 0;
			height: 100%;
		}
	</style>
	
	<section class="content">
		<div class="container-fluid">
			<!-- <div class="card">
				<div class="card-header" style="font-family:Cambria;">
					<h3 class="card-title" style="color:#4e73df;"><b>DELIVERY SYSTEM</b></h3>
					<div class="card-tools">
						<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fas fa-minus"></i></button>
					</div>
				</div>
				<div class="card-body">
					<div class="card-body row" style="padding:12px 0 6px">
						<div class="col-md-12">
							<div class="tab_dev"></div>
							<div style="display:none" id="tampil-data"></div>
						</div>
					</div>
				</div>
			</div> -->

			<div class="row">
				<div class="col-md-6">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">JADWAL PENGIRIMAN</h3>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
								<i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body" style="padding:12px 6px">
							<div class="card-body row" style="padding:0 0 3px;font-weight:bold">
								<div class="col-md-3" style="padding-bottom:3px">
									<select id="tahun" class="form-control select2" onchange="loadCalender('')">
										<?php 
											$thang = date("Y");
											$thang_maks = $thang + 1;
											$thang_min = $thang - 3;
											for ($th = $thang_min; $th <= $thang_maks; $th++)
											{ ?>
												<?php if ($th==$thang) { ?>
													<option selected value="<?= $th ?>"> <?= $thang ?> </option>
												<?php }else{ ?>
													<option value="<?= $th ?>"> <?= $th ?> </option>
												<?php }
											}
										?>
									</select>
								</div>
								<div class="col-md-3" style="padding-bottom:3px">
									<select id="bulan" class="form-control select2" onchange="loadCalender('')">
										<?php
											$month = strtoupper(date("F"));
											$bulan = [ '01' => "JANUARY", '02' => "FEBRUARY", '03' => "MARCH", '04' => "APRIL", '05' => "MAY", '06' => "JUNE", '07' => "JULY", '08' => "AUGUST", '09' => "SEPTEMBER", '10' => "OCTOBER", '11' => "NOVEMBER", '12' => "DECEMBER" ];
											foreach ($bulan as $no => $namaBulan) {
												($month == $namaBulan) ? $slt = 'selected' : $slt = '';
											?>
												<option value="<?= $no ?>" <?= $slt ?>><?= $namaBulan ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-md-6" style="padding-bottom:3px"></div>
							</div>
							<div class="card-body row" style="padding:0 0 12px;font-weight:bold">
								<div class="col-md-6" style="padding-bottom:3px">
									<?php
										$id_sales = $this->session->userdata('id_sales');
										$akses_dd = $this->session->userdata('akses_dd');
										($id_sales != '' && $akses_dd == null) ? $wDsb = "disabled" : $wDsb = 'onchange="loadCalender('."''".')"';
									?>
									<select id="marketing" class="form-control select2" <?= $wDsb ?>>
										<?php
											($id_sales != '' && $akses_dd == null) ? $wSls = "AND id_sales='$id_sales'" : $wSls = "";
											($id_sales != '' && $akses_dd == null) ? $wSTT = "selected" : $wSTT = "";
											$query = $this->db->query("SELECT*FROM m_sales WHERE jn_sales='BOX' $wSls ORDER BY nm_sales");
											$html ='';
											$html .='<option value="">ALL MARKETING</option>';
											foreach($query->result() as $r){
												$html .='<option value="'.$r->id_sales.'" '.$wSTT.'>'.$r->nm_sales.'</option>';
											}
											echo $html
										?>
									</select>
								</div>
								<div class="col-md-6" style="padding-bottom:3px">
									<select id="customer" class="form-control select2" onchange="loadCalender('')">
										<option value="">ALL CUSTOMER</option>
									</select>
								</div>
							</div>
							<input type="hidden" id="h_marketing" value="">
							<input type="hidden" id="h_tgl" value="">
							<div class="kalender"></div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">REALISASI PENGIRIMAN</h3>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
								<i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body" style="padding:12px 6px">
							<div class="card-body row" style="padding:0 0 3px;font-weight:bold">
								<div class="col-md-3" style="padding-bottom:3px">
									<select id="real_tahun" class="form-control select2" onchange="loadRealCalender('')">
										<?php 
											$thang = date("Y");
											$thang_maks = $thang + 1;
											$thang_min = $thang - 3;
											for ($th = $thang_min; $th <= $thang_maks; $th++)
											{ ?>
												<?php if ($th==$thang) { ?>
													<option selected value="<?= $th ?>"> <?= $thang ?> </option>
												<?php }else{ ?>
													<option value="<?= $th ?>"> <?= $th ?> </option>
												<?php }
											}
										?>
									</select>
								</div>
								<div class="col-md-3" style="padding-bottom:3px">
									<select id="real_bulan" class="form-control select2" onchange="loadRealCalender('')">
										<?php
											$month = strtoupper(date("F"));
											$bulan = [ '01' => "JANUARY", '02' => "FEBRUARY", '03' => "MARCH", '04' => "APRIL", '05' => "MAY", '06' => "JUNE", '07' => "JULY", '08' => "AUGUST", '09' => "SEPTEMBER", '10' => "OCTOBER", '11' => "NOVEMBER", '12' => "DECEMBER" ];
											foreach ($bulan as $no => $namaBulan) {
												($month == $namaBulan) ? $slt = 'selected' : $slt = '';
											?>
												<option value="<?= $no ?>" <?= $slt ?>><?= $namaBulan ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-md-6" style="padding-bottom:3px"></div>
							</div>
							<div class="card-body row" style="padding:0 0 12px;font-weight:bold">
								<div class="col-md-6" style="padding-bottom:3px">
									<?php
										($id_sales != '' && $akses_dd == null) ? $wDsb2 = "disabled" : $wDsb2 = 'onchange="loadRealCalender('."''".')"';
									?>
									<select id="real_marketing" class="form-control select2" <?= $wDsb2 ?>>
										<?php
											($id_sales != '' && $akses_dd == null) ? $wSls2 = "AND id_sales='$id_sales'" : $wSls2 = "";
											($id_sales != '' && $akses_dd == null) ? $wSTT2 = "selected" : $wSTT2 = "";
											$query = $this->db->query("SELECT*FROM m_sales WHERE jn_sales='BOX' $wSls2 ORDER BY nm_sales");
											$html ='';
											$html .='<option value="">ALL MARKETING</option>';
											foreach($query->result() as $r){
												$html .='<option value="'.$r->id_sales.'" '.$wSTT2.'>'.$r->nm_sales.'</option>';
											}
											echo $html
										?>
									</select>
								</div>
								<div class="col-md-6" style="padding-bottom:3px">
									<select id="real_customer" class="form-control select2" onchange="loadRealCalender('')">
										<option value="">ALL CUSTOMER</option>
									</select>
								</div>
							</div>
							<input type="hidden" id="k_marketing" value="">
							<input type="hidden" id="k_tgl" value="">
							<div class="kal-pengiriman"></div>
						</div>
					</div>
				</div>
			</div>

			<?php if(in_array($this->session->userdata('level'), ['Admin', 'PPIC'])){ ?>
				<div class="row" id="routingp">
					<div class="col-md-12">
						<div class="card card-secondary card-outline">
							<div class="card-header" style="padding:12px">
								<h3 class="card-title" style="font-weight:bold;font-size:18px">ROUTING PRIORITY<span class="rinc-tgl" style="font-style:italic"></span></span></h3>
								<div class="card-tools">
									<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
									<i class="fas fa-minus"></i></button>
								</div>
							</div>
							<div class="card-body" style="padding:12px 6px">
								<div style="overflow:auto;white-space:nowrap">
									<div class="ds-rp"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>
			
			<div class="row" id="jadwal">
				<div class="col-md-12">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">RINCIAN JADWAL PENGIRIMAN<span class="rinc-tgl" style="font-style:italic"></span></h3>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
								<i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body" style="padding:12px 6px">
							<input type="hidden" id="r_tgl" value="">
							<input type="hidden" id="lvl" value="">
							<div style="overflow:auto;white-space:nowrap">
								<div class="ds-kiriman">-</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row" id="realisasi">
				<div class="col-md-12">
					<div class="card card-secondary card-outline">
						<div class="card-header" style="padding:12px">
							<h3 class="card-title" style="font-weight:bold;font-size:18px">RINCIAN REALISASI PENGIRIMAN<span class="rinc-real-tgl" style="font-style:italic"></span></h3>
							<div class="card-tools">
								<button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
								<i class="fas fa-minus"></i></button>
							</div>
						</div>
						<div class="card-body" style="padding:12px 6px">
							<input type="hidden" id="z_tgl" value="">
							<input type="hidden" id="p_urut" value="">
							<input type="hidden" id="p_tgl" value="">
							<div style="overflow:auto;white-space:nowrap">
								<div class="ds-suratjalan">-</div>
							</div>
							<div style="overflow:auto;white-space:nowrap">
								<div class="ds-pilihds"></div>
							</div>
						</div>
					</div>
				</div>
			</div>


		</div>
	</section>
</div>

<div class="modal fade" id="modalAccDss">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="judul-detail"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="padding:6px">
				<div id="modal-detail"></div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalAccDssRinci">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" style="font-weight:bold">RINCIAN KETERANGAN</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="padding:12px">
				<div style="overflow:auto;white-space:nowrap">
					<div id="modal-rincian"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalPlanDss">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" style="font-weight:bold">RINCIAN PLAN</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body" style="padding:12px">
				<div style="overflow:auto;white-space:nowrap">
					<div id="modal-plan"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="mymodal-img" class="modal-img">
	<img class="modal-img-content" id="img01">
</div>

<script type="text/javascript">
	const urlAuth = '<?= $this->session->userdata('level')?>';

	$(document).ready(function () {
		$('.select2').select2()
		loadCalender('')
		loadRealCalender('')
	});

	function planDSS(id_dev, i){
		$("#modalPlanDss").modal("show")
		let halaman = ($("#h_txt"+i).val() == undefined) ? '' : $("#h_txt"+i).val();
		let limit = ($("#q_txt"+i).val() == undefined) ? '' : $("#q_txt"+i).val();
		let ke_hal = ($("#ke_hal").val() == undefined) ? '' : $("#ke_hal").val();
		(halaman == '') ? $("#modal-plan").html(`. . .`) : $(".list-gdg").html('...');
		let tgl = $("#r_tgl").val();
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/planDSS') ?>',
			data: ({ tgl, tahun, bulan, id_dev, halaman, limit, ke_hal }),
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
				$("#modal-plan").html(data.html)
				$(".modal-open").css({"padding-right": "0"})
			}
		})
	}

	function accDSS(opsi, urut) {
		(opsi == 'User') ? opsi = 'INNER' : opsi = opsi;
		$("#judul-detail").html('<b>'+opsi+'</b>');
		$("#modal-detail").html(`. . .`)
		$("#modalAccDss").modal("show")
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/accDSS') ?>',
			data: ({ tgl, tahun, bulan, urut }),
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
				$("#modal-detail").html(data.html)
				$(".modal-open").css({"padding-right": "0"})
				swal.close()
			}
		})
	}

	function accDSSRinci(urut) {
		$("#modal-rincian").html(`. . .`)
		$("#modalAccDssRinci").modal("show")
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/accDSSRinci') ?>',
			data: ({ tgl, tahun, bulan, urut }),
			type: "POST",
			success: function(res) {
				data = JSON.parse(res)
				$("#modal-rincian").html(data.html)
				$(".modal-open").css({"padding-right": "0"})
				swal.close()
			}
		})
	}

	function btnAccDSS(urut, verif) {
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let keterangan = $("#ket_acc_dss").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/btnAccDSS')?>',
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
			data: ({ tgl, tahun, bulan, keterangan, urut, verif }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					$("#modalAccDss").modal("hide")
					$(".modal-open").css({"padding-right": "0"})
					$(".sidebar-mini").css({"padding-right": "0"})
					toastr.success(`<b>${data.msg}</b>`)
					ccDevSys(tgl, 'jadwal')
				}else{
					swal(`<b>${data.msg}</b>`, "", "error")
				}
			}
		})
	}

	function imgClick(klik)
	{
		let modal = document.getElementById('mymodal-img')
		let img = document.getElementById(klik)
		let modalImg = document.getElementById("img01")
		img.onclick = function(){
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

	function loadCalender(opsi) {
		let tgl = $("#h_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let marketing = $("#marketing").val()
		let h_marketing = $("#h_marketing").val()
		let customer = $("#customer").val()
		if(opsi == ''){
			$(".ds-kiriman").html('-')
			$(".rinc-tgl").html('')
		}
		$.ajax({
			url: '<?php echo base_url('Transaksi/loadCalender') ?>',
			data: ({ tgl, tahun, bulan, marketing, h_marketing, customer }),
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
				$(".kalender").html(data.html)
				$("#customer").html(data.htmlCustomer)
				$("#h_tgl").val('')
				$("#h_marketing").val(marketing)
				swal.close()
			}
		})
	}

	function ccDevSys(tgl, opsi) {
		let tahun = ''
		let bulan = ''
		if(opsi == 'jadwal'){
			tahun = $("#tahun").val()
			bulan = $("#bulan").val()
			$(".rinc-tgl").html('')
		}
		if(opsi == 'kirim'){
			tahun = $("#real_tahun").val()
			bulan = $("#real_bulan").val()
			$(".rinc-real-tgl").html('')
			$("#p_tgl").val('')
			$("#p_urut").val('')
			$(".ds-pilihds").html('')
		}
		let p_tgl = $("#p_tgl").val()
		let p_urut = $("#p_urut").val()
		let marketing = $("#marketing").val()
		let customer = $("#customer").val()
		let real_marketing = $("#real_marketing").val()
		let real_customer = $("#real_customer").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/ccDevSys') ?>',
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
			data: ({ tgl, tahun, bulan, p_tgl, p_urut, marketing, customer, real_marketing, real_customer, opsi }),
			success: function(res) {
				data = JSON.parse(res)
				if(opsi == 'jadwal'){
					$(".ds-kiriman").html(data.html)
					$(".rinc-tgl").html(data.tglRincian)
					$('.select2').select2()
					$("#h_tgl").val(tgl)
					$("#r_tgl").val(tgl)
					loadCalender('edit')
					if(urlAuth == 'Admin' || urlAuth == 'PPIC'){
						loadRoutingPriority()
					}
					location.href = '#jadwal';
				}
				if(opsi == 'kirim'){
					$(".btnDSRC").html('')
					$(".ds-suratjalan").html(data.htmlSJ)
					$(".rinc-real-tgl").html(data.tglRealRinc)
					$('.select2').select2()
					$("#k_tgl").val(tgl)
					$("#z_tgl").val(tgl)
					loadRealCalender('edit')
					location.href = '#realisasi';
				}
			}
		})
	}

	function loadRoutingPriority(){
		// $(".ds-rp").html('')
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/loadRoutingPriority') ?>',
			type: "POST",
			data: ({ tgl, tahun, bulan }),
			success: function(res) {
				data = JSON.parse(res)
				$(".ds-rp").html(data.html)
				if(data.html){
					swal.close()
				}
			}
		})
	}

	function clickRtPr(id_produk, opsi){
		$(".btn-clk-ptr"+id_produk).prop('disabled', true)
		let pr_cor1 = $("#pr_cor1"+id_produk).val()
		let pr_cor2 = $("#pr_cor2"+id_produk).val()
		let pr_flx1 = $("#pr_flx1"+id_produk).val()
		let pr_flx2 = $("#pr_flx2"+id_produk).val()
		let pr_flx3 = $("#pr_flx3"+id_produk).val()
		let pr_flx4 = $("#pr_flx4"+id_produk).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/clickRtPr') ?>',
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
			data: ({ pr_cor1, pr_cor2, pr_flx1, pr_flx2, pr_flx3, pr_flx4, id_produk, opsi }),
			success: function(res) {
				data = JSON.parse(res)
				console.log(data)
				if(data.data){
					toastr.success(`<b>${data.msg}</b>`)
					loadRoutingPriority()
				}else{
					swal(`<b>${data.msg}</b>`, "", "error")
					$(".btn-clk-ptr"+id_produk).prop('disabled', false)
				}
			}
		})
	}

	function loadRealCalender(opsi) {
		let tgl = $("#k_tgl").val()
		let tahun = $("#real_tahun").val()
		let bulan = $("#real_bulan").val()
		let real_marketing = $("#real_marketing").val()
		let k_marketing = $("#k_marketing").val()
		let real_customer = $("#real_customer").val()
		if(opsi == ''){
			$(".ds-suratjalan").html('-')
			$(".rinc-real-tgl").html('')
		}
		$.ajax({
			url: '<?php echo base_url('Transaksi/loadRealCalender') ?>',
			data: ({ tgl, tahun, bulan, real_marketing, k_marketing, real_customer }),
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
				$(".kal-pengiriman").html(data.html)
				$("#real_customer").html(data.htmlCustomer)
				$("#k_tgl").val('')
				$("#k_marketing").val(real_marketing)
				swal.close()
			}
		})
	}

	function dsUrut(id_dev) {
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let urut = $("#ds-urut"+id_dev).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/dsUrut') ?>',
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
			data: ({ id_dev, tgl, tahun, bulan, urut }),
			success: function(res) {
				data = JSON.parse(res)
				if(data.data){
					ccDevSys(tgl, 'jadwal')
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	function plhEksDS(urut) {
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let eks_ds = $("#eks_ds"+urut).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/plhEksDS') ?>',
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
			data: ({ tgl, tahun, bulan, urut, eks_ds }),
			success: function(res) {
				data = JSON.parse(res)
				if(data.data){
					ccDevSys(tgl, 'jadwal')
				}
			}
		})
	}

	function batalEksDS(urut) {
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/batalEksDS') ?>',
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
			data: ({ tgl, tahun, bulan, urut }),
			success: function(res) {
				data = JSON.parse(res)
				if(data.data){
					ccDevSys(tgl, 'jadwal')
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	function tglMuatEtaDSys(id_pelanggan, id){
		let eta_tiba = $('#eta_tiba'+id).val()
		$('.txt-eta-tiba'+id).html('-')
		$.ajax({
			url: '<?php echo base_url('Transaksi/tglMuatEtaDSys')?>',
			type: "POST",
			data: ({ id_pelanggan, eta_tiba }),
			success: function(res){
				data = JSON.parse(res)
				$('.txt-eta-tiba'+id).html(data.eta)
			}
		})
	}

	function btlRKtoSys(id_rk, tgl, urutSys)
	{
		let rtgl = $("#r_tgl").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/btlRKtoSys')?>',
			type: "POST",
			beforeSend: function() {
				swal({
					title: 'loading ...',
					allowEscapeKey : false,
					allowOutsideClick : false,
					onOpen: () => { swal.showLoading(); }
				})
			},
			data: ({ id_rk, tgl, urutSys }),
			success: function(res){
				data = JSON.parse(res)
				if(data.rk){
					ccDevSys(rtgl, 'jadwal')
				}
			}
		})
	}

	function addKLB(urut){
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let kalibrasi = $("#k-"+urut).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/addKLB')?>',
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
			data: ({ tgl, tahun, bulan, kalibrasi, urut }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					toastr.success(`<b>${data.msg}</b>`)
					ccDevSys(tgl, 'jadwal')
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		})
	}

	function cekFile(urut) {
		let mut_foto = $("#mut_foto_"+urut).val()
		if (mut_foto != '') {
			$(".save-kalibrasi"+urut).html(`<button class="btn btn-primary btn-xs" onclick="uploadKLB(${urut})" style="margin-top:5px"><i class="fas fa-save"></i> <b>SIMPAN</b></button>`)
		} else {
			$(".save-kalibrasi"+urut).html('')
		}
	}

	function uploadKLB(urut) {
		let tgl = $("#r_tgl").val()
		var form = $('#mut_kalibrasi_'+urut)[0];
		var data = new FormData(form);
		$(".save-kalibrasi"+urut).prop('disabled', true)
		$.ajax({
			url: '<?php echo base_url('Transaksi/uploadKLB') ?>',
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
				if (data.data) {
					toastr.success(`<b>${data.msg}</b>`)
					ccDevSys(tgl, 'jadwal')
				} else {
					$(".save-kalibrasi"+urut).prop('disabled', false)
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
				}
			}
		});
	}

	function batalKLB(urut){
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/batalKLB')?>',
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
			data: ({ tgl, tahun, bulan, urut }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					ccDevSys(tgl, 'jadwal')
				}else{
					swal.close()
				}
			}
		})
	}

	function pilihDSDS(tgl, urut) {
		$(".ds-pilihds").html('')
		$("#p_tgl").val('')
		$("#p_urut").val('')
		$.ajax({
			url: '<?php echo base_url('Transaksi/pilihDSDS')?>',
			type: "POST",
			data: ({ tgl, urut }),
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
			success: function(res){
				data = JSON.parse(res)
				$("#p_tgl").val(tgl)
				$("#p_urut").val(urut)
				// $(".ds-pilihds").html(data.html)
				swal({
					title : "OKE, PILIH PLAN",
					html : "",
					type : "success",
					confirmButtonText : "OK"
				});
			}
		})
	}

	function pilihDSRinc(urut){
		let z_tgl = $("#z_tgl").val() // real
		let tgl = $("#r_tgl").val() // plan
		let bulan = $("#bulan").val()
		let tahun = $("#tahun").val()
		let p_tgl = $("#p_tgl").val()
		let p_urut = $("#p_urut").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/pilihDSRinc')?>',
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
			data: ({ urut, tgl, bulan, tahun, p_tgl, p_urut }),
			success: function(res){
				data = JSON.parse(res)
				$("#p_tgl").val('')
				$("#p_urut").val('')
				ccDevSys(tgl, 'jadwal')
				ccDevSys(z_tgl, 'kirim')
			}
		})
	}

	function chkKLB(urut){
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let chk = $("#chk-"+urut).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/chkKLB')?>',
			type: "POST",
			data: ({ tgl, tahun, bulan, urut, chk }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					ccDevSys(tgl, 'jadwal')
				}else{
					swal.close()
				}
			}
		})
	}

	function tambahKet(urut){
		let tgl = $("#r_tgl").val()
		let tahun = $("#tahun").val()
		let bulan = $("#bulan").val()
		let keterangan = $("#isiKet-"+urut).val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/tambahKet')?>',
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
			data: ({ tgl, tahun, bulan, keterangan, urut }),
			success: function(res){
				data = JSON.parse(res)
				if(data.data){
					toastr.success(`<b>${data.msg}</b>`)
					ccDevSys(tgl, 'jadwal')
				}else{
					toastr.error(`<b>ADA KESALAHAN!</b>`)
					swal.close()
				}
			}
		})
	}

	function btnStokDev(id_dev){
		$(".btnbtn-ddvv").prop('disabled', true)
		let tgl = $("#r_tgl").val()
		let t_qty = $("#t_qty").val()
		$.ajax({
			url: '<?php echo base_url('Transaksi/btnStokDev')?>',
			type: "POST",
			data: ({ id_dev, t_qty }),
			success: function(res){
				data = JSON.parse(res)
				console.log(data)
				if(data.data){
					toastr.success(`<b>${data.msg}</b>`)
					$("#modalPlanDss").modal("hide")
					ccDevSys(tgl, 'jadwal')
				}else{
					toastr.error(`<b>${data.msg}</b>`)
					swal.close()
					$(".btnbtn-ddvv").prop('disabled', false)
				}
			}
		})
	}

</script>
