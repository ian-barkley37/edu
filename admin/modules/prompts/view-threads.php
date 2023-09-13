<?php
$module_name = "prompts";
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../inc/includes.php");
require_once(__DIR__."/../../inc/header.php");

if (isset($_REQUEST['action']) && $_REQUEST['action'] == "view-threads") {
    $prompt = $prompts->get(addslashes($_REQUEST['id']));
}

$getPromptThreads = $messages->getThreadByPrompt($prompt->id);
$threadCount = $getPromptThreads->rowCount();
?>

    <div class="modal modal-xl fade" id="modalMessages" tabindex="-1" aria-labelledby="modalMessagesLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalMessagesLabel">Conversation history</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div id="overflow-chat">

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Prompt: <?php echo $prompt->name; ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo $base_url; ?>/admin/prompts" class="btn btn-danger btn-primary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 table-responsive">
            <table class="table table-striped border  align-middle">
                <thead>
                <tr>
                    <th scope="col" style="width: 1%;"></th>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Expert</th>
                    <th scope="col">Url</th>
                    <th scope="col">Temp.</th>
                    <th scope="col">Status</th>
                    <th scope="col">Model</th>
                    <th scope="col">Embed chat</th>
                    <th scope="col">Package</th>
                    <th scope="col" class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>

                    <tr data-id="<?php echo $prompt->id; ?>">
                        <td class="handle" style="cursor: move;">&#9776;</td>
                        <td><div class="wrapper-form-img"><img src="<?php echo $base_url; ?>/public_uploads/<?php echo $prompt->image; ?>" onerror="this.src='https://placehold.co/640x700'"></div></td>
                        <td><?php echo truncateText($prompt->name,15); ?></td>
                        <td><?php echo truncateText($prompt->expert,20); ?></td>
                        <td><a href="<?php echo $base_url."/chat/".$prompt->slug; ?>" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-up-right"></i> View</a></td>
                        <td><?php echo $prompt->temperature; ?></td>
                        <td>
                            <div class="form-check form-switch form-switch-lg">
                                <input class="form-check-input" type="checkbox" role="switch" id="statusSwitch-<?php echo $prompt->id; ?>" <?php echo ($prompt->status == 1) ? 'checked' : ''; ?>>
                            </div>
                        </td>
                        <td><?php echo $prompt->API_MODEL; ?></td>
                        <td>
                            <?php if ($prompt->allow_embed_chat) { ?>
                                <button class="btn btn-success btn-sm btn-show-embed-code" data-slug="<?php echo $prompt->slug; ?>" data-bs-toggle="modal" data-bs-target="#modalCopyCode"><i class="bi bi-share"></i> Yes, see code</button>
                            <?php } else { ?>
                                No
                            <?php } ?>
                        </td>
                        <td>

                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-module="<?php echo $module_name; ?>"  data-id="<?php echo $prompt->id; ?>"><i class="bi bi-trash-fill fs-6"></i></button>
                            <a href="<?php echo $base_url."/admin/".$module_name."/edit/".$prompt->id; ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square fs-6"></i></a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <hr>
        <h5>Threads (<?php echo $threadCount; ?>)</h5>
        <ul class="list-group">
                                <?php
                                $n = 1;
                                foreach ($getPromptThreads as $showThreads){
                                    $numMessages = $messages->getByThread($showThreads->id_thread)->rowCount();
                                    ?>
                                    <li class="list-group-item justify-content-between align-items-center pt-3 pb-3">
                                        <div class="ms-2 mb-2 col">
                                            <strong class="color-blue">Chat <?php echo $countThreads - $n + 1;?></strong><br>
                                            <div class="mt-1"><?php echo truncateText($showThreads->last_message_content,200); ?></div>
                                            <small><?php echo $showThreads->created_at;?></small>
                                        </div>
                                        <div>
                                            <a data-bs-toggle="modal" data-bs-target="#modalMessages" class="btn btn-success btn-sm" href="#" onclick="getMessagesJson('<?php echo $showThreads->id_thread; ?>')"><i class="bi bi-chat-dots"></i><span data-feather="message-square"></span> View (<?php echo $numMessages-1; ?>) messages</a>
                                            <span class="dropdown">
													  <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
													    Options
													  </button>
													  <ul class="dropdown-menu">
						                	<li><a class="dropdown-item" href="<?php echo $base_url; ?>/download-chat/<?php echo $showThreads->slug; ?>/<?php echo $showThreads->id_thread; ?>?format=txt"><i class="bi bi-filetype-txt"></i> Download (.txt)</a></li>
						                	<li><hr class="dropdown-divider"></li>
						                	<li><a class="dropdown-item" href="<?php echo $base_url; ?>/download-chat/<?php echo $showThreads->slug; ?>/<?php echo $showThreads->id_thread; ?>?format=pdf"><i class="bi bi-filetype-pdf"></i> Download (.pdf)</a></li>
						                	<li><hr class="dropdown-divider"></li>
						                	<li><a class="dropdown-item" href="<?php echo $base_url; ?>/download-chat/<?php echo $showThreads->slug; ?>/<?php echo $showThreads->id_thread; ?>?format=docx"><i class="bi bi-filetype-docx"></i> Download (.docx)</a></li>
													  </ul>
													</span>
                                        </div>
                                    </li><?php $n++; } ?>
                            </ul>
                        </div>

        </ol>

    </div>

<?php
require_once("../../inc/footer.php");
?>