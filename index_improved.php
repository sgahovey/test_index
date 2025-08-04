<?php
error_reporting(E_ALL);
session_start();
require($_SERVER['DOCUMENT_ROOT']."/base_adm/config/config.global.inc.php");
require($_SERVER['DOCUMENT_ROOT']."/base_adm/config/dbconfig.inc.php");
require($_SERVER['DOCUMENT_ROOT']."/base_adm/lib/lib.main.inc.php");
require($_SERVER['DOCUMENT_ROOT']."/base_adm/lib/lib.db.inc.php");

if (isset($_GET['page']) && $_GET['page'] == "livret/autoevaluation/index")
{
	Header("Location:/site/livret/index.php?".$_SERVER['QUERY_STRING']);
	exit;
}
elseif (!isset($_GET['annee_universitaire']) || $_GET['annee_universitaire'] <> '2025-2026')
{
	Header("Location:/site/preinscription/index.php?annee_universitaire=2025-2026");
	exit;
}
else
{
/*	if ($_GET['annee_universitaire'] <> param('annee_universitaire_inscription') && $_GET['annee_universitaire'] <> '2025-2026')
		error("Il n'est pas possible de s'incrire sur l'année universitaire ".$_GET['annee_universitaire']);
*/
}

header("Content-Type: text/html; charset=UTF-8"); 
?>
<!doctype html>
<html>
<head>
	<title>Formations <?php echo $_GET['annee_universitaire'] ?></title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="robots"		content="noindex, nofollow">
	<meta name="viewport"	content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- favicon.ico -->
	<link href="data:image/x-icon;base64,Qk04AwAAAAAAADYAAAAoAAAAEAAAABAAAAABABgAAAAAAAIDAADDDgAAww4AAAAAAAAAAAAA/////////////////////////v7/6Ob1y8bnw7/j09Dq8/L6////////////////////////////////////1NDraV28OSqpZ1u7eXDDXVG3Py+slI3O+vr9////////////////////////vLfgOCmpcmfA5+X0////////////zMjnRTeuiIDJ////////////////////4d7xPC6ral+8+vn8////////////////////v7riNiip4N7x////////////////g3rHNyip3dvw/////////////////////////Pz9k4vO4+Hy////////////+Pj8PzGsZ1u7////////////////////////////////////////////////////3dvvNCWnl5DQ////////////////////////////////////////////////////zMnoNCWorKbY////////////////////////////////////////////////////zcroNSaorKXZ////////////////////////////////////////////////////4N7wNCWomJDQ////////////////////////////////////////////////////+/r9QjOsaV68////////////////////////////////////////////////////////h37IOCmp4uDx////////////////////////vLfgmJHQ+vn8////////////////4+HyPy+sc2jA+/v+////////////////8vD5UUSyXFC3////////////////////////wb3iOiuqdmvB4d/x////////3NruZVq7PC2r0c7q////////////////////////////3tvvfnXFQDGsSTuvSDuvPS2qdGrB2tfu////////////////////////////////////////+Pf85+b05uTz9vX7////////////////////AAA=" rel="icon" type="image/x-icon" />	
	<link rel="stylesheet"	type="text/css"		href="/base_adm/config/css/style.css">

	<?php
	$tab_librairies = [
			'jquery',
			'jqueryui',
			'twitter-bootstrap',
			'bootstrap-icons',
			'jquery.tablesorter',
			'jquery-validate',
			'fancyapps-ui',
			'synthesys.io'];
	
	libraries($tab_librairies);
	?>
	
<style type="text/css">

@keyframes fadein {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes bounceScrollInstruction {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}

@keyframes pulseButton {
  0% { box-shadow: 0 0 0 0 rgba(193, 0, 42, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(193, 0, 42, 0); }
  100% { box-shadow: 0 0 0 0 rgba(193, 0, 42, 0); }
}

@keyframes slideInFromBottom {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Amélioration du scroll indicator */
.scroll-indicator {
  position: sticky;
  top: 10px;
  z-index: 10;
  background: white;
  padding: 10px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  margin-bottom: 15px;
  animation: slideInFromBottom 0.5s ease-out;
}

.progress-ring {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: conic-gradient(#c1002a 0deg, #e0e0e0 0deg);
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  color: #c1002a;
  margin-right: 15px;
  transition: background 0.3s ease;
}

/* Empêche le bouton "Choisir" de déborder en mobile */
@media (max-width: 768px) {
  #diplomes_table td:nth-child(3) {
    text-align: center !important;
  }

  .badge-niveau {
    display: block;
    margin-top: 4px;
  }

  #diplomes_table td:nth-child(2) {
    word-wrap: break-word;
    max-width: 250px;
  }

  .select_diplome {
    width: 100%;
    max-width: 130px;
    margin-top: 8px;
  }
  
  /* RGPD responsive improvements */
  #00_clauses_RGPD {
    margin-top: 20px;
    padding: 0 10px;
  }
  
  #image_div {
    height: 150px;
  }
  
  .my-button {
    font-size: 13px;
    padding: 8px 12px;
  }
  
  #progress-indicator {
    margin: 15px 0;
    padding: 12px;
  }
  
  #progress-indicator h4 {
    font-size: 16px;
  }
  
  .progress-ring {
    width: 40px;
    height: 40px;
    margin-right: 10px;
  }
  
  #scrollable-content {
    height: 180px !important;
    font-size: 14px;
  }
  
  .action-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 15px;
  }
  
  .action-buttons button {
    width: 100%;
    padding: 12px;
    font-size: 16px;
  }
}

/* Mobile très petit */
@media (max-width: 480px) {
  .filiere {
    font-size: 13px;
    padding: 10px 12px;
  }

  .badge-niveau {
    font-size: 12px;
    padding: 3px 8px;
  }

  .btn-danger.select_diplome {
    font-size: 13px;
    padding: 6px 10px;
  }
  
  #image_div {
    height: 120px;
  }
  
  #scrollable-content {
    height: 160px !important;
    font-size: 13px;
  }
}

.scrollbar {
	height: 200px;
	max-width: 600px;
	overflow: auto;
	border: 2px solid #e0e0e0;
	border-radius: 10px;
	position: relative;
}

/* Amélioration des scrollbars */
.scrollbar::-webkit-scrollbar {
  width: 12px;
}

.scrollbar::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 6px;
}

.scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #c1002a, #ff6b35);
  border-radius: 6px;
  border: 2px solid #f1f1f1;
}

.scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #a80022, #e55a2b);
}

/* Indicateur de fin de scroll */
.scroll-end-indicator {
  position: absolute;
  bottom: 10px;
  right: 10px;
  background: rgba(193, 0, 42, 0.9);
  color: white;
  padding: 5px 10px;
  border-radius: 15px;
  font-size: 12px;
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
}

.scroll-end-indicator.show {
  opacity: 1;
}

#diplomes_table {
  width: 100%;
  max-width: 1000px;
  border-collapse: separate;
  border-spacing: 0 10px;
}

#diplomes_table thead th {
  background-color: transparent;
  color: #333;
  border-bottom: 2px solid #ccc;
  font-weight: 600;
  padding: 10px;
}

#diplomes_table tbody tr {
  background-color: #f9f9f9;
  transition: all 0.2s ease;
  border-radius: 10px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.05);
}

#diplomes_table tbody tr:hover {
  background-color: #f1f1f1;
  transform: translateY(-2px);
}

.diplome-row {
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  border-radius: 8px;
  margin-bottom: 10px;
}

#diplomes_table td {
  padding: 15px;
  vertical-align: middle;
  border: none;
}

#diplomes_table td:nth-child(1) {
  font-weight: bold;
  color: #222;
}

#diplomes_table td:nth-child(2) {
  font-size: 15px;
}

#diplomes_table button.select_diplome {
  background-color: #dc3545;
  color: white;
  border-radius: 25px;
  padding: 6px 16px;
  font-weight: 600;
  transition: background-color 0.3s ease;
}

#diplomes_table button.select_diplome:hover {
  background-color: #c82333;
}

#ue_table {
  border-collapse: separate;
  border-spacing: 0 10px;
  width: 100%;
  max-width: 1000px;
  font-size: 14px;
}

#ue_table thead th {
  background-color: transparent;
  color: #212529;
  font-weight: 600;
  padding: 10px;
  border-bottom: 2px solid #dee2e6;
}

#ue_table tbody tr {
  background-color: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.05);
  transition: all 0.2s ease;
}

#ue_table tbody tr:hover {
  background-color: #e9ecef;
  transform: translateY(-2px);
}

#ue_table td {
  padding: 15px;
  vertical-align: middle;
  border: none;
}

#ue_table td:nth-child(2) {
  font-weight: bold;
  color: #333;
}

#ue_table td:nth-child(3) {
  font-weight: 500;
}

#ue_table .btn-danger,
#ue_table .btn-secondary {
  border-radius: 50px;
  font-weight: bold;
  padding: 4px 12px;
  transition: all 0.3s ease;
}

#ue_table .btn-danger:hover,
#ue_table .btn-secondary:hover {
  opacity: 0.9;
  transform: scale(1.05);
}

#financement2 {
  font-size: 14px !important;
  padding: 12px 18px !important;
  width: 350px !important;
  height: 45px !important;
}

/* Champs financement / financement2 */
#financement,
#financement2 {
  border-radius: 10px;
  padding: 12px 24px;
  font-size: 14px;
  border: 1px solid #ced4da;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05);
  transition: all 0.2s ease-in-out;
}

#financement:focus {
  border-color: #c1002a;
  box-shadow: 0 0 0 2px rgba(193, 0, 42, 0.2);
}

/* Label texte (ex: "Vous êtes :") */
td:first-child {
  font-weight: 500;
  color: #555;
  padding-right: 10px;
}

/* Switch Travailleurs handicapés */
.form-check-input:checked {
  background-color: #c1002a;
  border-color: #c1002a;
}

/* Accordéon Filtres */
.accordion-item {
  border: 1px solid #dee2e6;
  border-radius: 8px;
  overflow: hidden;
}

.accordion-button {
  font-weight: 600;
  color: #212529;
  background-color: #f8f9fa;
}

.accordion-button:not(.collapsed) {
  background-color: #e9ecef;
  color: #c1002a;
}

.accordion-button:focus {
  box-shadow: none;
}

#titre-domaine {
  margin-bottom: 20px;
  background-color: #fff5f8;
  border-left: 4px solid #c1002a;
  padding: 10px 15px;
  font-weight: 600;
  color: #c1002a;
  font-size: 16px;
  display: inline-block;
  border-radius: 6px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: box-shadow 0.3s ease;
}

#titre-domaine:hover {
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  background-color: #fff5f8;
}

.badge-niveau {
  color: #fff;
  font-size: 13px;
  padding: 4px 10px;
  border-radius: 12px;
  margin-top: 4px;
  display: inline-block;
  font-weight: 600;
  line-height: 1.2;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  background-color: #ADB5BD;
}

.badge-bac2 { background-color: #F0AD4E; }
.badge-bac3 { background-color: #5BC0DE; }
.badge-bac4 { background-color: #5CB85C; }
.badge-bac5 { background-color: #9370DB; }
.badge-niveau:hover{
  filter: brightness(1.1);
  cursor: default;
}

/* Agrandir la case à cocher "Travailleur handicapé" */
#travailleur_handicape {
  transform: scale(1.5);
  margin-right: 12px;
}

/* RESPONSIVE */
.main {
  padding-top: 100px;
  padding-left: 20px;
  padding-right: 20px;
  height: 100%;
  max-width: 1200px;
  margin: 0 auto;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #c1002a #f1f1f1;
}

/* Scrollbar Chrome/Edge */
.scrollbar::-webkit-scrollbar {
  width: 8px;
}
.scrollbar::-webkit-scrollbar-track {
  background: #f8f8f8;
}
.scrollbar::-webkit-scrollbar-thumb {
  background-color: #C1002a;
  border-radius: 6px;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

#scrollable-content + button,
#scrollable-content + button + button {
  margin-top: 15px;
}

#scrollable-content {
  margin-bottom: 25px;
}

#scroll_instruction {
  animation: bounceScrollInstruction 1.5s infinite;
  margin-top: 16px;
  margin-bottom: 16px;
}

#image_div {
  position: relative;
  max-width: 600px;
  width: 100%;
  height: 200px;
  overflow: hidden;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

#image_background {
  width: 100%;
  height: 100%;
  background-image: url('/site/preinscription/pexels-pixabay-261681.jpg');
  background-size: cover;
  background-position: center;
  position: relative;
  display: flex;
  align-items: flex-end;
  justify-content: flex-end;
  padding: 15px;
  filter: brightness(0.9);
  opacity: 1;
}

.my-button {
  background-color: #c1002a;
  color: white;
  font-weight: bold;
  border-radius: 8px;
  padding: 10px 16px;
  font-size: 14px;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
  transition: all 0.2s ease;
  border: none;
  cursor: pointer;
}

.my-button:hover:not(:disabled) {
  background-color: #a80022;
  transform: scale(1.05);
}

.my-button:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
  transform: none;
  animation: none;
}

.my-button.pulse {
  animation: pulseButton 2s infinite;
}

#00_clauses_RGPD {
    margin-top: 90px;
}

.filiere {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 200px;
  height: 60px;
  margin: 8px;
  padding: 12px 16px;
  border-radius: 12px;
  background-color: #c1002a;
  color: #fff;
  font-weight: 600;
  font-size: 14px;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: normal;
  text-align: center;
  line-height: 1.3;
  width: 100%;
  font-size: 16px;
  padding: 16px 20px;
  margin: 6px 0;
}

.filiere:hover {
  background-color: #a80022;
  transform: translateY(-3px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.filiere.selected {
  background-color: #0069d9 !important;
  color: #fff;
}

@media (max-width: 768px) {
  #diplomes_table,
  #ue_table {
    font-size: 13px;
    table-layout: fixed;
    word-wrap: break-word;
  }

  #diplomes_table th,
  #diplomes_table td,
  #ue_table th,
  #ue_table td {
    padding: 8px;
    white-space: normal;
  }

  #diplomes_table td:nth-child(2),
  #ue_table td:nth-child(3) {
    max-width: 200px;
  }

  .select_diplome {
    width: 100%;
    max-width: 120px;
    font-size: 12px;
    padding: 6px 10px;
  }
}

@media (max-width: 768px) {
  #ue_table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
    font-size: 13px;
  }

  #ue_table th, #ue_table td {
    white-space: normal;
    word-break: break-word;
    vertical-align: middle;
    min-width: 120px;
  }

  #ue_table td:nth-child(3) {
    max-width: 300px;
  }

  #ue_table button {
    font-size: 12px;
    padding: 6px 10px;
  }
}

@keyframes pulseCart {
  0%   { transform: scale(1); }
  50%  { transform: scale(1.15); }
  100% { transform: scale(1); }
}

#cart_link.pulse {
  animation: pulseCart 1s ease-in-out infinite;
  border: 2px solid #c31b31;
  box-shadow: 0 0 10px #c31b3175;
}

#toast-message {
  position: fixed;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  background: #12304D;
  color: white;
  padding: 12px 20px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
  font-size: 14px;
  display: none;
  z-index: 9999;
}

</style>
	
</head>

<script>
var first_hit=true;

function init_classe_2(annee_universitaire)
{
	$( "#classe_2" ).html("");

	// Chargement initial
	$.getJSON("classe_2_select_json.php?annee_universitaire="+annee_universitaire, function(data){
		
		$("#classe_2").html("<option value='' selected>Choisir un domaine</option>");

		$(data).each(function(i, classe_2){

			$("#classe_2").append($("<option value=\""+classe_2+"\">").append(classe_2));
		});

	})
	.done(function(){

		$("#classe_2").change(function(){
			
			init_ue(annee_universitaire)
		});

	})
	.fail(function(e){
	})
	.always(function(){
	});
}

function cart_nb()
{
	$.ajax({
		async: true,
		type: "GET",
		url: "/site/preinscription/cart/cart_nb.php",
		data: '',
		success: function(nb_ue) {
			$('#badge').html(nb_ue);

			if (nb_ue != 0) {
				$('#badge').show();
				$('#cart_link').addClass('pulse');
			} else {
				$('#badge').hide();
				$('#cart_link').removeClass('pulse');
			}
		}
	});
}

function add_cart(id_ue,id_diplome,annee_universitaire)
{
	$.ajax({
		async: true,
		type:		"GET",
		url:		"/site/preinscription/cart/add.php",
		data:		'id_ue='+id_ue,
		success:	function(response){
				
			if (response == "ok")
			{
				cart_nb();
				init_ue(annee_universitaire);
				showToast("🛒 Unité ajoutée ! Cliquez sur le panier pour valider votre inscription.");

			}
		}
	});
}

function delete_cart(id_ue,id_diplome,annee_universitaire)
{
	$.ajax({
		async: true,
		type:		"GET",
		url:		"/site/preinscription/cart/delete.php",
		data:		'id_ue='+id_ue,
		success:	function(response){
				
			if (response == "ok")
			{
				cart_nb();
				init_ue(annee_universitaire);
				init_cart(id_diplome,annee_universitaire);
			}
		}
	});
}

function empty_cart(id_diplome,annee_universitaire)
{
	$.ajax({
		async: true,
		type:		"GET",
		url:		"/site/preinscription/cart/empty.php",
		data:		'',
		success:	function(response){
				
			if (response == "ok")
			{
				cart_nb();
				init_ue(annee_universitaire);
				init_cart(id_diplome,annee_universitaire);
				$('#cart_link').show();
			}
		}
	});
}

// ---------------
// PANIER EN POPUP
// ---------------
function init_cart(id_diplome,annee_universitaire)
{
	
	// Chargement initial
	$.getJSON('/site/preinscription/cart/index_json.php?annee_universitaire=<?php echo $_GET['annee_universitaire'] ?>', function(data){
		
		$('#tbody_cart_in_diplome').empty();
		$('#tbody_cart_out_diplome').empty();

		$(data.in_diplome).each(function(i, data_from_json){
			
			$('#tbody_cart_in_diplome').append($("<tr>").append(
				$("<td>").html(data_from_json.id_ue),
				$("<td>").html(data_from_json.intitule),
				$("<td style='text-align:center'>").html("<i value='"+data_from_json.id_ue+"' style='color:red;cursor:pointer' class='delete_cart bi bi-trash fa-lg'></i>"))

			);
			
		});

		// Affiche ou masque la table hors diplome
		if ($(data.out_diplome).length > 0)
			$('#cart_table_out_diplome').show();
		else
			$('#cart_table_out_diplome').hide();

		
		$(data.out_diplome).each(function(i, data_from_json){
			
			$('#tbody_cart_out_diplome').append($("<tr>").append(
				$("<td>").html(data_from_json.id_ue),
				$("<td>").html(data_from_json.intitule),
				$("<td style='text-align:center'>").html("<i value='"+data_from_json.id_ue+"' style='color:red;cursor:pointer' class='delete_cart bi bi-trash fa-lg'></i>"))

			);
			
		});

		// Active ou desactive le bouton vider la selection
		if (data.length == 0 || data.financement === null)
		{
			$("#je_me_preinscris").prop("disabled",true);
			$("#empty_cart").prop("disabled",true);
		}
		else
		{
			$("#je_me_preinscris").prop("disabled",false);
			$("#empty_cart").prop("disabled",false);
		}

	})
	.done(function(){

		$(".delete_cart").click(function(){
					
			delete_cart($(this).attr('value'),id_diplome,annee_universitaire);
		});

	})
	.fail(function(e){
	})
	.always(function(){
	});
}

function update_cpf_in_session()
{
	$.ajax({
		async: true,
		type:		"GET",
		url:		"/site/preinscription/cpf.php",
		data:		'',
		success:	function(cpf){

			if (cpf == 0)
				$('#info_CPF').html("Le diplôme n'est pas eligible CPF");
			else
				$('#info_CPF').html("Le diplôme est pas eligible CPF");
		}
	});
	
}

// -------------------------
// SITUATION --> FINANCEMENT
let selectedFinancement = '';

select_defaut_financement();

function init_financement() {
	$.getJSON('/site/preinscription/situation_json.php', function(data) {
	
		const $select = $('#financement');
		$select.empty();

		// Ajouter l'option par défaut désactivée
		$select.append(
			$('<option>', {
				value: '',
				text: "Veuillez d'abord sélectionner un financement",
				disabled: true,
				selected: true
			})
		);

		// Parcourir les groupes
		$(data).each(function(i, group) {
			
			const $optgroup = $('<optgroup>', { label: group.name });

			// Ajouter les options à ce groupe
			$.each(group.items, function(value_, text_) {

				$optgroup.append(
					$('<option>', {
						value: value_,
						text: text_
					})
				);
			});

			// Ajouter le groupe au select
			$select.append($optgroup);
		});
		
	})
	.fail(function() {
		alert("Erreur lors du chargement des situations de financement.");
	});
}

function select_defaut_financement() {

	const selectedFinancement = "<?= isset($_SESSION['preinscription']['financement']) ? $_SESSION['preinscription']['financement'] : '' ?>";

	if (selectedFinancement)
		$('#financement').val(selectedFinancement);

}

function select_defaut_financement2()
{
	const selectedFinancement2 = "<?= isset($_SESSION['preinscription']['financement2']) ? $_SESSION['preinscription']['financement2'] : '' ?>";
	if (selectedFinancement2) {
		$('#financement2').val(selectedFinancement);
	}
}

function select_diplome(id_diplome,code_diplome)
{
	current_code_diplome = code_diplome;

	if (code_diplome != "")
	{
		$('#fiche_descriptive_diplome').html("<a href='/site/docs/pdf/fiches_formation/2025-2026/"+code_diplome+"' target='_blank'><i style='color:red' class='bi bi-file-earmark-pdf fa-lg'></i></a>");
	}

	
	$('#id_diplome').val(id_diplome);

	$("#niveau_multi_annee").html("");

	// Specifie les année dans le menu deroulant
	// Ex : L1 / L2 / L3

	
	// Chargement initial DIPLOMES
	$.getJSON('/base_adm/super/formation/diplomes/index_json.php?annee_universitaire=2025-2026&id_diplome='+id_diplome, function(data){
		
		$("#niveau_multi_annee").append($("<option value=''>").append("Choix année"));
		
		$(data).each(function(i, data_from_json){
	
			
			// Nom diplome
			$('#diplome_name').html("<b>"+data_from_json.specialite_diplome+"</b><br>"+data_from_json.titre_diplome.replace('PARCOURS DE FORMATION UEs', '<b>Unités à la carte</b>'));
		

			
	let dossier = data_from_json.dossier_candidature;
	let intitule = data_from_json.specialite_diplome;

	// Message Région conditionnel
	$("#financement").on("change", function () {
		let financement = $("#financement option:selected").text();
		if (dossier !== "RUTL.pdf" && financement.toLowerCase().includes("demandeur d'emploi")) {
			$("#message_region_reunion").html(
			"<div style='background:#e0f7fa;color:#004d40;padding:15px;border-radius:8px;border:1px solid #b2ebf2'>" +
			"<strong>ℹ️ Informations :</strong><br>L'intégralité des frais de formation est prise en charge par la <strong>Région Réunion</strong> pour toute personne sans emploi <strong>inscrite à France Travail (cat. 1 à 4).</strong><br>" +
			"Un justificatif vous sera demandé lors de votre inscription, à fournir auprès de votre centre régional.<br>Vous pouvez poursuivre votre pré-inscription en ligne. <br>Nos conseillers se tiennent à votre disposition pour toute information au📞 02 62 42 28 37 – <a href='mailto:info@cnam.re'>info@cnam.re</a></div>"
		).show();
		} else {
			$("#message_region_reunion").hide();
		}
	});

	if (dossier && dossier.trim() !== "") {
	const dossier_url = "/base_adm/super/formation/diplomes/dossier_candidature/" + dossier;
	$("#message_dossier_candidature").html(
		"📌 <strong>Important :</strong> Nous vous rappelons que l'accès à la formation <strong>" + intitule + "</strong> se fait sur dossier de candidature.<br><br>" +
		"Merci de télécharger le dossier " +
		"<a href='" + dossier_url + "' target='_blank' title='Télécharger le dossier de candidature'>" +
		"<i class='bi bi-file-earmark-pdf fa-lg' style='color:red; font-size: 1.2em;'></i>" +
		"</a> et de nous le retourner dûment renseigné avant la date limite.<br>" +
		"Vous pouvez poursuivre votre pré-inscription en ligne jusqu'à l'étape finale mais celle-ci ne sera prise en compte qu'après la validation de votre dossier.<br><br>" +
		"<i>Nos conseillers se tiennent à votre disposition pour toute information au <strong>02 62 42 28 37</strong> ou par <strong>info@cnam.re</strong></i>"
	).show();
}
 else {
		$("#message_dossier_candidature").hide();
	}
	
			$(data_from_json.annees).each(function(j, annee){
				$("#niveau_multi_annee").append($("<option value='"+annee+"'>").append("Année "+annee));
			});

		});
	})
	.done(function(){
		
		update_cpf_in_session();
	});

	// Vide le panier lors de la selection d'un diplome hors 2201
	if (id_diplome != 2201)
	{
		first_hit = true;
		empty_cart(id_diplome,'2025-2026')
	}
	
	$.ajax({
		type:		"GET",
		url:		"store_in_session/diplome.php",
		data:		"id_diplome="+id_diplome+"&niveau_multi_annee="+$('#niveau_multi_annee').val(),
		beforeSend:	function() {
			},
		complete:	function() {	
			},
		success:	function(response) {
			if (response == "ok")
			{
				$('#00_clauses_RGPD').hide();
				$('#01_choix_filiere').hide();
				$('#02_choix_enseignement').show();
				$('#02_choix_enseignement_top').show();
				$('#cart_link').show();
				
				init_ue('2025-2026');
			}
		}
	});

	// Chargement du panier
	$("#cart_link").attr('href','cart/index.php?annee_universitaire=2025-2026&id_diplome='+id_diplome);					
}

function init_filiere(annee_universitaire)
{
	var colmax = 6;
	var data_diplome = new Array();
	
	// Chargement initial FILIERES
	$.getJSON('/site/preinscription/domaines_diplomes_json.php?annee_universitaire='+annee_universitaire, function(data){
		
		var html = "";
		
		$(data).each(function(i, data_from_json){
			if (i%colmax == 0)
				html += "<tr>";

			// Filière hors AUTRE=22
			//         hors INTEC=15
			if (data_from_json.id_filiere != 22 && data_from_json.id_filiere != 15)
			{
				html += "<td><div class='filiere' id='"+data_from_json.id_filiere+"'>"+data_from_json.intitule+"</div></td>";
			}

			if (i%colmax == colmax-1)
				html += "</tr>";

			data_diplome[data_from_json.id_filiere] = data_from_json.diplomes;
		});

		// UE a la carte
		html += "<td><div class='filiere' id='22' style='background-color:#ff6633'>Unités à la carte</div></td>";

		$(tbody_filieres).html(html);

	})
	.done(function(){

		$("#cart_link").prop("disabled", true);
		$("#financement").change(function(){
			
			if ($("#financement").val() != '')
			{
				$.ajax({
					type:		"GET",
					url:		"/site/preinscription/store_in_session/financement.php",
					data:		"financement="+$("#financement").val(),
					beforeSend:	function() {
						},
					complete:	function() {	
						},
					success:	function(response) {
					}
				});

			}

		});

		$("#financement2").change(function(){
			
			if ($("#financement2").val() != '')
			{
				$.ajax({
					type:		"GET",
					url:		"/site/preinscription/store_in_session/financement.php",
					data:		"financement2="+$("#financement2").val(),
					beforeSend:	function() {
						},
					complete:	function() {	
						},
					success:	function(response) {
					}
				});

			}

		});

		// FILIERE
		$( ".filiere").click(function(){
		
			$( ".filiere").each(function( index ) {
				$(this).css('background-color','#C1002a');
			});

			
			$(this).css('background-color','grey');
		
			$('#diplomes_table').show();

			//SCROLL Automatique lorsqu'on choisit une filiere
			$('html, body').animate({
			scrollTop: $('#diplomes_table').offset().top
			}, 600);

			// Chargement initial DIPLOMES
				
			$('#tbody_diplomes').empty();

			data2 = data_diplome[$(this).attr('id')];

			for (var i=0; i < data2.length; i++)
			{
				// Hors DNMad
				if (data2[i].code_diplome != 'DNMAD_GR')
				{
					let niveauClass = data2[i].niveau_sortie.replace('+', '').replace('Bac', 'bac'); // ex: Bac+3 → bac3

					$('#tbody_diplomes').append($("<tr>").append(
						$("<td style='vertical-align: middle'>").html("<span style='font-weight:bold'>"+data2[i].code_diplome+"</span><br>"+data2[i].credits_ECTS),
						$("<td style='vertical-align: middle'>").html(
							"<b>" + data2[i].specialite_diplome.replace('PARCOURS DE FORMATION UEs', 'Unités à la carte') + "</b><br>" +
							data2[i].titre_diplome + 
							(data2[i].niveau_entree ? "<br><span class='badge-niveau badge-" + niveauClass + "'>🎓 Niveau d'entrée : " + data2[i].niveau_entree + "</span>" : "")
						+
							(data2[i].niveau_sortie ? "<br><span class='badge-niveau badge-" + niveauClass + "'>🎓 Niveau de sortie : " + data2[i].niveau_sortie + "</span>" : "")
						),
						$("<td style='text-align:right;vertical-align: middle'>").html("<button class='btn btn-danger select_diplome' style='width:105px;display:inline' class='btn btn-danger' code_diplome='"+data2[i].code_diplome+"' value='"+data2[i].id_diplome+"'>Choisir <i class='bi bi-chevron-right fa-lg'></i></button>"))
					);

				}
			}
			
	
			$(".select_diplome").click(function(){
				
				select_diplome($(this).attr('value'),$(this).attr('code_diplome'));

			});

			$("#travailleur_handicape").click(function(){

				$.ajax({
					type:		"GET",
					url:		"store_in_session/travailleur_handicape.php",
					data:		"travailleur_handicape="+$("#travailleur_handicape").prop('checked'),
					beforeSend:	function() {
						},
					complete:	function() {	
						},
					success:	function(response) {
						if (response == "ok")
						{
						}
					}
				});

			});

		});
	
	})
	.fail(function(e){
	})
	.always(function(){
	});
}

function init_ue(annee_universitaire)
{
	classe_2 = $("#classe_2").val();
	
	// Afficher / masquer le boutton "Retour au diplome"
	if (classe_2 != "")
		$( "#return_to_diplome" ).show();
	else
		$( "#return_to_diplome" ).hide();

	// Chargement initial
	$.getJSON('/site/preinscription/index_ue_json.php?'+$("#filtres").serialize(), function(data){
		
		$("#tbody_ue_diplome").empty();

		$(data).each(function(i, data_from_json){
			
			$("#tbody_ue_diplome").append($("<tr>").append(
				$("<td style='text-align:center;vertical-align: middle'>").html((data_from_json.in_cart)?"<button style='width:70px' class='btn btn-danger delete_cart annee_"+data_from_json.annee+"' value='"+data_from_json.id_ue+"'><i class='bi bi-cart-dash fa-lg'></i>☑</button>":"<button style='width:70px' class='btn btn-secondary add_cart annee_"+data_from_json.annee+"' value='"+data_from_json.id_ue+"'><i class='bi bi-cart-plus fa-lg'></i>☐</button>"),
				$("<td style='text-align:center;vertical-align: middle'>").html("<b>"+data_from_json.id_ue+"</b><br>"+data_from_json.credits_ects+" ECTS"),
				$("<td style='vertical-align: middle'>").html(data_from_json.intitule),
				$("<td style='text-align:center;vertical-align: middle'>").html(data_from_json.annee),
				$("<td style='text-align:center;vertical-align: middle'>").html(data_from_json.semestre.replace('0', 'annuel')),
				$("<td style='text-align:center;vertical-align: middle'>").html(($('#id_diplome').val() != 2201)?	data_from_json.obligatoire:""),
				$("<td style='text-align:center;vertical-align: middle'>").html(data_from_json.modalites)
			));
			
		});

	})
	.done(function(){
	
		// Valide chaque UE de maniere automatique hors UE
		if ($('#id_diplome').val() != 2201 && first_hit)
		{
			var nb_element_select = $('#niveau_multi_annee').find('option').length
			
			// --------------------------
			// ON A SELECTIONNÉ UNE ANNÉE
			// --------------------------
			if ($("#niveau_multi_annee").val() != "")
			{
				$.ajax({
					async: true,
					type:		"GET",
					url:		"/site/preinscription/cart/empty.php",
					data:		'',
					success:	function(nb_ue){
							
						cart_nb();
						init_ue('2025-2026');
						init_cart($('#id_diplome').val(),'2025-2026');

					
						// Ajoute uniquement les UE de l'année selectionnée
						$(".annee_"+$("#niveau_multi_annee").val()).each(function(){
							add_cart($(this).attr('value'),$('#id_diplome').val(),annee_universitaire);

						});
					
					}
				});
				
			}
			// ---------------------------------------------------
			// EXEMPLE : 2 ELEMENT SELECT ==> ON SELECTIONNNE TOUT
			// ---------------------------------------------------
			//	<option>Veuillez selectionner l'annee</option>
			//	<option>Année 1</option>
			else if (nb_element_select <= 2)
			{
				$(".add_cart").each(function(){
					add_cart($(this).attr('value'),$('#id_diplome').val(),annee_universitaire);
				});
			}
			first_hit = false;
		}

		
		$(".add_cart").click(function(){
			add_cart($(this).attr('value'),$('#id_diplome').val(),annee_universitaire);
		});

		$(".delete_cart").click(function(){
			delete_cart($(this).attr('value'),$('#id_diplome').val(),annee_universitaire);
		});

	})
	.fail(function(e){
	})
	.always(function(){
	});
}

Fancybox.bind('[data-type="ajax"]', {
	closeButton: true,
	dragToClose: false,
	closeButton : "inside",
	click: false,
	on: {
		closing: function (fancybox, event) {
		},
	},
});

function updateScrollProgress() {
	const scrollElement = $('#scrollable-content')[0];
	const scrollTop = scrollElement.scrollTop;
	const scrollHeight = scrollElement.scrollHeight - scrollElement.clientHeight;
	const progress = (scrollTop / scrollHeight) * 100;
	
	$('#scroll-progress-fill').css('width', progress + '%');
	
	// Mettre à jour l'anneau de progression
	const degrees = (progress / 100) * 360;
	$('.progress-ring').css('background', `conic-gradient(#c1002a ${degrees}deg, #e0e0e0 ${degrees}deg)`);
	
	// Changer le texte en fonction du progrès
	if (progress < 25) {
		$('#scroll-text').html('<strong>Faites défiler</strong> le texte ci-dessous pour continuer');
		$('#scroll-icon').text('🔽');
	} else if (progress < 50) {
		$('#scroll-text').html('Continuez la lecture... <strong>' + Math.round(progress) + '%</strong>');
		$('#scroll-icon').text('📖');
	} else if (progress < 85) {
		$('#scroll-text').html('Presque terminé... <strong>' + Math.round(progress) + '%</strong>');
		$('#scroll-icon').text('⏳');
	} else if (progress < 95) {
		$('#scroll-text').html('Plus que quelques lignes... <strong>' + Math.round(progress) + '%</strong>');
		$('#scroll-icon').text('🎯');
	} else {
		$('#scroll-text').html('<strong>✅ Lecture terminée !</strong> Vous pouvez maintenant accepter');
		$('#scroll-icon').text('✅');
		$('.progress-ring').text('✓');
	}
}

$(document).ready(function() {

	init_financement();
	
	select_defaut_financement2();
	
	//Conditions d'appartenance
	$("#financement").change(function () {
    const financementVal = $(this).val();

	    const labels = {
        "A": "Prise en charge Région (cat. 1 à 4 France Travail)",
        "B": "Transition pro ou financement entreprise",
        "C": "Financement CPF",
        "D": "Financement personnel autres publics",
        "E": "Alternance"
    };

let mapping = null;

    // 👉 mapping uniquement si ce n'est PAS CPN9900A

if (current_code_diplome !== "CPN9900A") {
    mapping = {
        "1": ["A"],
        "2": ["D"],
        "3": ["B", "C", "D"],
        "4": ["E"],
        "5": ["E"],
        "6": ["E"],
        "7": ["C", "D"],
        "8": ["D"]
    };
}
   let options = "";
    const values = mapping ? mapping[financementVal] : null;

    if (values) {
        values.forEach((val, i) => {
            options += `<option value="${val}"${i === 0 ? " selected" : ""}>${labels[val]}</option>`;
        });
        $("#financement2")
            .html(options)
            .prop("disabled", values.length === 1)
            .trigger("change");
    } else {
        // Si pas de mapping (ex: CPN9900A), on affiche tous les labels sauf "A"
        options += `<option value="">Veuillez sélectionner un coût</option>`;
        for (const val in labels) {
            // Ne pas afficher "A" pour CPN9900A
            if (current_code_diplome === "CPN9900A" && val === "A") continue;

            options += `<option value="${val}">${labels[val]}</option>`;
        }
        $("#financement2")
            .html(options)
            .prop("disabled", false);
    }
});
	
	// Chargement initial
	$.getJSON("etat.php", function(data){

		//data.enable=true;
		
		if (!data.enable)
		{
			$('#main').html("<br>&nbsp;<br>&nbsp;<br>&nbsp;"+data.text_disable);
		}
		else
		{
			if ($('#00_clauses_RGPD').is(':hidden'))
			{
				console.log("00_clauses_RGPD hidden");
			}
			else
			{
				console.log("00_clauses_RGPD show");
			}

			// --------------------
			// Checkbox : J'accepte - Version améliorée
			// --------------------	
			$('#scrollable-content').scroll(function() {
				updateScrollProgress();
				
				var scrollHeight = $(this).prop('scrollHeight');
				var scrollTop = $(this).scrollTop();
				var clientHeight = $(this).prop('clientHeight');

				// Vérifier si l'utilisateur a atteint le bas de la page
				if (parseInt(scrollHeight - scrollTop) <= clientHeight + 5) {
					// Activer la case à cocher avec animation
					$('#accepter_conditions').prop('disabled', false).addClass('pulse');
					$('#renonce').prop('disabled', false);
					$('#info_complementaire').fadeOut();
					
					// Afficher message de confirmation
					$('#scroll-text').html('<strong>✅ Parfait !</strong> Vous pouvez maintenant cliquer sur "J\'accepte"');
					$('#scroll-icon').text('🎉');
				}
			});

			$("#accepter_conditions").click(function() {
				$("#began_preinscription").prop('disabled', false).addClass('pulse');
						
				$("#accepter_conditions").fadeOut();
				$("#renonce").fadeOut();
				$("#scrollable-content").slideUp();
				$("#progress-indicator").slideUp();
				
				// Changer le texte du bouton principal
				$("#began_preinscription").html('🚀 Commencer ma préinscription <i class="bi bi-chevron-right fa-lg"></i>');
			});
			
			$("#renonce").click(function() {
				document.location.href='https://www.cnam.re/'
			});

			// --------------
			// INITIALISATION
			// --------------
			init_classe_2('2025-2026');
			init_filiere('2025-2026');
			cart_nb();
			$("#niveau_multi_annee").html("");

			// Verifie si les cookies sont acceptés
			$.ajax({
				async: true,
				type:		"GET",
				url:		"/site/preinscription/cookie/accept_cookie_state.php",
				data:		'',
				success:	function(response){
						
					// Si diplome deja selectionné : ne pas afficher a nouveau le choix des filieres
					if (response == "ok" && $('#id_diplome').val() == "")
					{
						$('#00_clauses_RGPD').hide();
						$('#01_choix_filiere').show();
						$('#02_choix_enseignement').hide();
						$('#02_choix_enseignement_top').hide();
					}
				}
			});

			$("#began_preinscription").click(function() {

				$.ajax({
					type:		"GET",
					url:		"store_in_session/accept_cookie.php",
					data:		"",
					beforeSend:	function() {
						},
					complete:	function() {	
						},
					success:	function(response) {
						if (response == "ok")
						{
							// Un id_diplome est deja selectionnné (depuis le site)
							//  > on ne passe pas par la grille des filieres / diplomes
							if ($("#id_diplome").val() != "")
							{
								select_diplome($("#id_diplome").val(),'')
							}
							// On affiche grille filiere diplomes
							else
							{
								$('#00_clauses_RGPD').hide();
								$('#01_choix_filiere').show();
								$('#02_choix_enseignement').hide();
								$('#02_choix_enseignement_top').hide();
							}

						}
					}
				});

			});

			$("#retour_filiere").click(function() {

				$('#00_clauses_RGPD').hide();
				$('#01_choix_filiere').show();
				$('#02_choix_enseignement').hide();
				$('#02_choix_enseignement_top').hide();
				$('#cart_link').hide();

			});

			$("#return_to_diplome").click(function() {

				$('#classe_2 option[value=""]').prop('selected', true);

				init_ue('2025-2026')

			});

			$("#niveau_multi_annee").change(function() {
				
				first_hit=true;
				init_ue('2025-2026');
			});

			$("#semestre").change(function() {
				init_ue('2025-2026');
			});

			$("#modalite").change(function() {
				init_ue('2025-2026');
			});

		}
	});

});

function showToast(message) {
  const toast = document.getElementById("toast-message");
  toast.innerText = message;
  toast.style.display = "block";
  
  setTimeout(() => {
    toast.style.display = "none";
  }, 4000);
}

</script>

<body style='margin:0px'>

<?php
if (isset($_GET['id_diplome']) && $_GET['id_diplome'] <> '')
{
	?>
	<script>
	$(document).ready(function() {

		var id_diplome = '<?php echo $_GET['id_diplome'] ?>';
		
		$('#id_diplome').val(id_diplome);

	});
	let current_code_diplome = "";

	</script>
	<?php
}
?>

<!-- Navbar -->
<div style='position: fixed;top:0px;background-color: #C1002a;width:100vw;z-index:2;height:94px'>
	
	<div style='max-width:740px;text-align:right;width:100%'>

		<!-- CART -->
		<a id='cart_link' data-fancybox data-type='ajax' href='' class='btn btn-light'title="Cliquez ici pour valider votre inscription" style='display:none;position:relative;top:18px;width:90px;right:40px;text-align:center;z-index:2' type='button' disabled><i style='color:red' class="bi bi-cart fa-2x"></i><span id='badge' style='color:white;position:relative;top:-12px;left:-10px' class="badge bg-danger"></span></a>

		<!-- Logo -->
		<img style="position:absolute; top:0px; left:28px; width:180px;" src="/base_adm/images/logos/cnam/cnam_reunion_blanc.png">

		<!-- Label -->
		<div style='position:absolute;top:68px;left:40px;color:white'>Formations 2025-2026</div>
	
	</div>

</div>

<div id='main' class='main' >

	<!--
	====================
	PAGE 00 Clauses RGPD - VERSION AMÉLIORÉE
	====================
	-->
	<div id='00_clauses_RGPD' style='margin-top:40px'>
		
		<div id="image_div">
			<div id="image_background">
				<button class="my-button btn btn-danger" id="began_preinscription" disabled>Je commence la préinscription <i class="bi bi-chevron-right fa-lg"></i></button>
			</div>
		</div>

		<!-- Indicateur de progression et instructions claires -->
		<div id="progress-indicator" style="margin-top: 20px; padding: 15px; background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); border-radius: 10px; border-left: 4px solid #c1002a; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
			<div style="display: flex; align-items: center; margin-bottom: 10px;">
				<div class="progress-ring">1</div>
				<div>
					<h4 style="margin: 0; color: #c1002a; font-size: 18px;">📋 Étape 1 : Lecture des conditions d'utilisation</h4>
					<p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Prenez connaissance des informations importantes ci-dessous</p>
				</div>
			</div>
			<div id="scroll-progress-bar" style="background: #e0e0e0; height: 6px; border-radius: 3px; margin-top: 10px;">
				<div id="scroll-progress-fill" style="background: linear-gradient(90deg, #c1002a, #ff6b35); height: 100%; width: 0%; border-radius: 3px; transition: width 0.3s ease;"></div>
			</div>
			<p id="scroll_instruction" style="color: #666; font-size: 14px; margin: 10px 0 0 0; display: flex; align-items: center;">
				<span id="scroll-icon" style="font-size: 20px; margin-right: 8px; animation: bounceScrollInstruction 1.5s infinite;">🔽</span>
				<span id="scroll-text"><strong>Faites défiler</strong> le texte ci-dessous jusqu'en bas pour continuer</span>
			</p>
		</div>
		
		<div id="scrollable-content" class='scrollbar' style='margin-top:20px; border: 2px solid #e0e0e0; border-radius: 10px; position: relative;'>

		<p>La préinscription en ligne vous permet de remplir votre dossier d'inscription pour l'année en cours. Elle ne vous engage pas mais constitue une étape préalable indispensable à votre inscription au centre régional du Cnam, à l'exception des formations soumises à candidature pour lesquelles la procédure est décrite dans la fiche diplôme correspondante.</p>

		<p>Avant de procéder à votre préinscription en ligne, assurez-vous d'avoir pris connaissance des informations sur le déroulement de la formation qui vous intéresse. Pour valider votre inscription de manière définitive, merci de vous rendre auprès de votre centre régional du Port muni(e) des pièces à fournir une fois votre préinscription en ligne terminée.

		<p>ATTENTION, la préinscription en ligne concerne UNIQUEMENT les résidents de la région REUNION. Pour les personnes de l'extérieur, merci de vous rapprocher du centre Cnam de votre lieu de résidence.</p>

		<p>Le service accueil du centre régional reste à votre disposition pour toute information au 0262.42.28.37 ou sur info@cnam.re</p>

		<p>Conformément au Règlement européen sur la Protection des Données personnelles (RGPD) entré en vigueur le 25 mai 2018 :</p>

		<ol>

			<!-- 1 -->
			<li>J'autorise l'AGCNAM REUNION à traiter mes données personnelles dans son Système d'Informations, pour la gestion administrative, financière et pédagogique de ma formation, et ce pendant toute la durée légale de conservation de ces données.</li>

			<!-- 2 -->
			<li>J'autorise l'AGCNAM REUNION à transmettre mes données personnelles au Conseil Régional de La REUNION, pour toute la durée de l'année universitaire en cours, afin de bénéficier de financements possibles du Conseil Régional de La REUNION. Ces transmissions pourront se faire, à la demande du Conseil Régional de La REUNION, hors de l'année universitaire en cours, à fin de contrôle de leurs financements.</li>

			<!-- 3 -->
			<li>J'autorise l'AGCNAM REUNION à transmettre mes données personnelles à REUNION PROSPECTIVE COMPETENCES, pour toute la durée de l'année universitaire en cours, afin de bénéficier de financements possibles du Conseil Régional de La REUNION. Ces transmissions pourront se faire, à la demande de REUNION PROSPECTIVE COMPETENCES, hors de l'année universitaire en cours, à fin de statistiques demandées par le Conseil Régional de La REUNION.</li>

			<!-- 4 -->
			<li>J'autorise l'AGCNAM REUNION à transmettre mes données personnelles au Pôle Emploi de La REUNION, pendant toute la durée de l'année universitaire en cours, en cas de financement de ma formation par cet organisme. Ces transmissions pourront se faire, à la demande du Pôle Emploi de La REUNION, hors de l'année universitaire en cours, à fin de contrôle de leurs financements.</li>

			<!-- 5 -->
			<li>J'autorise l'AGCNAM REUNION à transmettre mes données personnelles au TRANSITIONS PRO REUNION, pendant toute la durée de l'année universitaire en cours, en cas de financement de ma formation par cet organisme. Ces transmissions pourront se faire, à la demande du TRANSITIONS PRO REUNION, hors de l'année universitaire en cours, à fin de contrôle de leurs financements.</li>

			<!-- 6 -->
			<li>J'autorise l'AGCNAM REUNION à transmettre mes données personnelles à l'OPCO de mon employeur, pendant toute la durée de l'année universitaire en cours, en cas de financement de ma formation par cet organisme. Ces transmissions pourront se faire, à la demande de l'OPCO de mon employeur, hors de l'année universitaire en cours, à fin de contrôle de leurs financements.</li>
		
		</ol>

		<p>Le refus des autorisations 2, 3, 4, 5 et/ou 6 entraînera une facturation de la formation au tarif « Entreprises », n'intégrant aucune prise en charge financière du Conseil Régional, du Pôle Emploi, de TRANSITIONS PRO REUNION et/ou de l'OPCO de mon employeur. Dans ce cas, nous vous remercions de bien vouloir procéder à votre inscription en vous présentant directement au centre régional du Cnam muni(e) de l'ensemble des pièces à fournir.</p>

		<p>Je souhaite débuter ma pré-inscription en ligne et donne mon autorisation au Cnam de La Réunion de stocker et traiter dans son Système numérique d'Informations l'ensemble de mes données personnelles que je m'apprête à saisir comme indiqué précédemment.
		En l'absence de votre autorisation sur le stockage et le traitement de vos données personnelles par l'AGCNAM REUNION, votre pré-inscription en ligne ne peut être validée.</p> 		
		
		<p>Notre site utilise des cookies. Un cookie est un fichier contenant un identifiant (une chaîne de caractères des lettres et des chiffres) envoyé par un serveur Web à un navigateur Web et stocké par le navigateur.
		
		<p><b>Cookies permanents</b><br>
		Nous ne stockons pas de cookie permanent sur votre ordinateur

		<p><b>Cookies de session</b><br>
		Un cookie de session expirera à la fin de la session utilisateur lorsque le navigateur Web est fermé.<br>
		Données stockées dans votre cookie :
		<ul>
			<li>Diplôme choisi</li>
			<li>Financement choisi</li>
			<li>Choix des UE dans le panier</li>
			<li>Identifiant de session</li>
		</ul>
		</p>
		
		<div class="scroll-end-indicator">
			🎯 Fin du document atteinte !
		</div>
		
		</div>
		
		<div class="action-buttons">
			<button style='margin-top:10px' id="accepter_conditions" disabled='disabled' class='btn btn-primary'>✅ J'accepte les conditions</button>
			<button style='margin-top:10px' id='renonce' disabled='disabled' class='btn btn-outline-secondary'>❌ Je renonce</button>
		</div>
		
		<br><span style='color:red; display: flex; align-items: center; margin-top: 10px;' id='info_complementaire'>
			<span style='font-size: 20px; margin-right: 8px;'>⚠️</span>
			<span>Veuillez lire les conditions en entier en faisant défiler le texte ci-dessus</span>
		</span>
		
	</div>

	
	<!--
	=====================
	PAGE 01 CHOIX FILIERE
	=====================
	-->
	<div id='01_choix_filiere' style='display:none;margin-top:50px'>
		<!-- Dans quel domaine souhaitez-vous vous former ? -->
<div id="titre-domaine">🎯 Dans quel domaine souhaitez-vous vous former ?</div>

<p style="color:#666;font-size:14px;margin-bottom:8px">Cliquez sur un domaine ci-dessous :</p>

		<div style="overflow: auto">
			<!-- TABLE FILIERE -->
			<table id='filiere_table' style='margin-top:20px'>
			<thead>
			</thead>
			<tbody id='tbody_filieres'>
			</tbody>
			</table>
		</div>

		<p style="font-size: 14px; color: #666; margin-top: 10px;">
		</p>

		<!-- TABLE DIPLOMES -->
		<table id='diplomes_table' style='margin-top:20px;display:none;max-width:1000px' class='table table-striped'>
		<thead>
		<tr>
			<th>Code diplôme</th>
			<th>Nom diplôme</th>
			<th></th>
		</tr>
		</thead>
		<tbody id='tbody_diplomes'>
		</tbody>
		</table>
	</div>

	<!--
	===============================
	PAGE 02 Choix des enseignements
	===============================
	-->

	<!-- Retour Filiere -->
	<div style='display:none;width:50px;position:fixed;left:6px;top:28px;z-index:2' id='02_choix_enseignement_top'>
		<button class='btn btn-light btn-sm' id='retour_filiere' type='button' style='width:32px'><i class='bi bi-chevron-left'></i></button></div>

	<div id='02_choix_enseignement' style='display:none;margin-top:40px'>
		
		<!-- Affichage du nom du diplome -->
		<div colspan='5' id='diplome_name'></div>

		<div id="message_dossier_candidature" style="
  margin-top: 20px;
  margin-bottom: 25px;
  display: none;
  background-color: #fff8e1;
  color: #5d4037;
  padding: 20px 25px;
  border-radius: 10px;
  border-left: 6px solid #f57c00;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  font-size: 15px;
  line-height: 1.6;
">
	</div>

		<div style="overflow: auto">

			<table style='margin-top:10px' cellpadding="5">
			<tbody>
			<tr>
				<td></td>
				<td>1- Vous êtes :</td>
				<td>2- Financement envisagé :</td>
			</tr>
			<tr>
				<td></td>
				<td>
					<select class="form-select" id="financement" name="financement" style="width:300px" required>
					</select>			
				</td>
				<td>
					<select class="form-select" id="financement2" name="financement2" style="width:300px" required>
					</select>			
				</td>
			</tr>
			<tr>
				<td colspan='2'>
					<div class="form-check form-switch" style="margin-left:12px">
					<input class="form-check-input" type="checkbox" role="switch" id="travailleur_handicape">
					<label class="form-check-label" for="travailleur_handicape">Travailleur handicapé</label>
					</div>
				</td>
			</tr>
			
			</table>
			
<div id="message_region_reunion" style="display:none; margin-bottom:15px;"></div>

			<div class="accordion" id="accordionExample" style='margin-top:10px;width:680px'>

				<div class="accordion-item">
					<h2 class="accordion-header" id="headingTwo">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
					<i class="bi bi-filter"></i> Filtres
					</button>
					</h2>
					<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
						<div class="accordion-body" style='padding-top:5px;padding-bottom:5px;padding-right:0px;padding-left:0px'>
						
						<form id='filtres'>
							<input type="hidden" name="annee_universitaire" value="<?php echo $_GET['annee_universitaire'] ?>">
							<input type="hidden" id="id_diplome"			name="id_diplome"			value="">

							<table cellpadding="5" style='margin-top:0px;width:640px'>
							<tbody>
							<tr>
								<tr>
	<td style="font-size:1em; font-weight: bold;">Période de formation :</td>
	<td style="font-size:1em; font-weight: bold;">Modalités</td>
</tr>
							<tr>
								<td>
									<select class="form-select" id="semestre" name="semestre" style='width:170px'>
										<option value="">Tous</option>
										<option value="1">1er semestre</option>
										<option value="2">2ème semestre</option>
										<option value="annuel">Annuel</option>
									</select>
								</td>
								<td>
									<select class="form-select" id="modalite" name="modalite" style='width:300px'>
										<option value="">Tous</option>
										<option value="soleil">Présentiel en journée</option>
										<option value="lune">Présentiel en soirée</option>
										<option value="lune_oeil">Présentiel en soirée + webconférence</option>
										<option value="foad_sortante">100% distanciel</option>
									</select>
								</td>
							</tr>
							<tr>
									<td colspan="2" style="font-size:0.8em;">
Si vous souhaitez individualiser votre parcours de formation et choisir d'autres unités hors cursus à ajouter à votre inscription, vous pouvez le faire ici en choisissant les domaines de formation qui vous intéressent.</td>
							</tr>
							<tr>
								<td style="font-size:0.8em; font-weight: bold;">Domaine des UE à la carte :</td>
								<td colspan='3'>
								<select class="form-select" id="classe_2" name="classe_2" style="width:400px;display:inline"></select>
									<button class='btn btn-secondary' type='button' id='return_to_diplome' style='display:none;display:inline;margin-top:10px'><i class='bi bi-chevron-left fa-lg'></i> Retour au diplôme</button>
								</td>
							</tr>
							</tbody>
							</table>
						</form>

						</div>
					</div>
				</div>
			</div>

		</div>
		<!-- TEXTE et LIEN VERS FICHE DESCRIPTIVE (pdf) -->
<div class="description-diplome" style="margin-top: 20px; font-size: 16px; line-height: 1.5;">
  <p style="margin-bottom: 0;">
    <strong>Sélectionnez les unités</strong> pour lesquelles vous souhaitez vous inscrire.
    <br class="d-sm-none">
    Les unités sont pré-cochées par défaut, vous pouvez les décocher si nécessaire.
    <br>
    Pour en savoir plus, consultez la fiche descriptive de formation :
    <span id="fiche_descriptive_diplome" style="display:inline-block; margin-left: 5px;"></span>
  </p>
</div>

<br>

				<th><select class='form-select' id='niveau_multi_annee' style='width:140px;display:inline'></select></th>

		<!-- TABLE UE -->
		<div style="overflow: auto">
			<table  id='ue_table' class='table table-striped' style='margin-top:15px;max-width:640px'>
			<thead>
			<tr>
				<th></th>
				<th>Code</th>
				<th>Intitulé</th>
				<th>Sem.</th>
				<th></th>
				<th>Modalité</th>
			</tr>
			</thead>
			<tbody id='tbody_ue_diplome'>
			</tbody>
			</table>
		</div>

		<p>Semestre = FOD : Sous reserve de l'ouverture à distance par un centre CNAM</p>

	</div>

</div>

<div id="toast-message"></div>
</body>
</html>