<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
use Edugpt\PlagiarismDetector\PlagiarismFinder;

$module_name = "safeguards";
$use_save_absolute = true;
$use_codemirror = true;
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../inc/includes.php");
require_once(__DIR__."/../../inc/header.php");
require_once(__DIR__."/../../helpers/render-header-module.php");
renderLanguageSection("<i class='bi bi-shield-slash fs-3'></i> Safeguards  Beta", $module_name, "");
require_once(__DIR__."/../../helpers/message-session.php");

if(!empty($_POST['original'])) {

    var_dump($_POST['original']);

    $plarg = new PlagiarismFinder($_POST['original']);

    $plarg->processOriginal();

    $text = $plarg->highlightPlagiarism();
}


?>

<style>

    .highlighted {
        background-color: yellow;
        /* Any other styles you want to apply to highlighted sections */
    }
</style>
  <div>

      <p>Early beta on our tooling for detecting if text was generated on our platform.</p><br>

    <form method="post" novalidate enctype="multipart/form-data">

      <fieldset class="border rounded-2 p-3 mb-4">
        <legend><h5>Example Text</h5></legend>
        <div class="row align-middle">

          <div class="col-md-12">
            <textarea name="original" class="form-control" style="height:200px" placeholder="some text or paragraph"><?php echo $_POST['original']; ?></textarea>
          </div>

            <div class="col-md-12">
           <?php if($text) : ?>
               <h1>Regenerated Output</h1>
        <div class="form-control"><?php echo $text; ?></div>
        <?php endif; ?>
            </div>

        </div>
      </fieldset>

    <div class="d-grid">
      <button class="btn btn-success text-uppercase fw-bold mb-2 submit-button" type="submit">Save</button>
    </div>

    <input type="hidden" name="id" value="1">
    <input type="hidden" name="action" value="edit">
  </form>
  </div>


  <div id="formErrorToast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi bi-exclamation-octagon"></i>Attention: Please check all mandatory fields.
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>      

  <?php
  require_once("../../inc/footer.php");
  ?>