<?php
    function CastToXBytes($size, &$count) {
        if (!isset($count)) $count = 0;
        $count += $size;
        if ( $size < 1024 ) {
            $result = $size . " b";
        } elseif ( $size < 1048576 ) {
            $result = ($size / 1024.0) . " kb";
        } elseif ( $size < 1073741824 ) {
            $result = ($size / 1048576.0) . " mb";
        } else {
            $result = ($size / 1073741824.0) . " gb";
        }
        return $result;
    }

    function StatusClass($file) {
        if ( $file->status == 7 ) {
            return '<span class="badge bg-info" style="font-size:12px;">Paused</span>';
        } elseif ( $file->src_count_xfer > 0 ) {
            return '<span class="badge bg-success" style="font-size:12px;">Downloading</span>';
        } else {
            return '<span class="badge bg-warning text-dark" style="font-size:12px;">Waiting</span>';
        }
    }

    function StatusString($file) {
        if ( $file->status == 7 ) {
            return 'Paused';
        } elseif ( $file->src_count_xfer > 0 ) {
            return 'Downloading';
        } else {
            return 'Waiting';
        }
    }

    function StatusCode($file) {
        if ( $file->status == 7 ) {
            return 1; // Paused
        } elseif ( $file->src_count_xfer > 0 ) {
            return 0; // downloading
        } else {
            return -1; // waiting
        }
    }

    function PrioString($file) {
        $prionames = array(0 => "Low", 1 => "Normal", 2 => "High",
            3 => "Very high", 4 => "Very low", 5=> "Auto", 6 => "Release");
        $result = $prionames[$file->prio];
        if ( $file->prio_auto == 1) {
            $result = $result . "&nbsp(auto)";
        }
        return $result;
    }

    $sort_order; $sort_reverse;

    function my_cmp($a, $b) {
        global $sort_order, $sort_reverse;

        switch ( $sort_order) {
            case "size": $result = $a->size > $b->size; break;
            case "size_done": $result = $a->size_done > $b->size_done; break;
            case "progress": $result = (((float)$a->size_done)/((float)$a->size)) > (((float)$b->size_done)/((float)$b->size)); break;
            case "name": $result = $a->name > $b->name; break;
            case "speed": $result = $a->speed > $b->speed; break;
            case "scrcount": $result = $a->src_count > $b->src_count; break;
            case "status": $result = StatusClass($a) > StatusClass($b); break;
            case "prio": $result = $a->prio < $b->prio; break;
        }

        if ( $sort_reverse ) {
            $result = !$result;
        }
        return $result;
    }

    function create_prg_bar($file) {
        $done = ((float)$file->size_done*100)/((float)$file->size);
        $status = StatusCode($file);

        switch (StatusCode($file)) {
            case -1: // waiting
                $status = 'class="progress-bar bg-warning"';
                break;
            case 0: // downloading
                $status = 'class="progress-bar bg-info"';
                break;
            case 1: // paused
                $status ='class="progress-bar bg-info"';
                break;
            default: // paused
                $status ='class="progress-bar bg-danger"';
                break;
        }
        return '	<div class="progress" style="margin: 0px;"
                    data-bs-toggle="popover" data-bs-placement="bottom" data-bs-title="Segments"
                    data-bs-html="true" data-bs-trigger="hover" data-bs-content='. "'" . $file->progress . "'" . '>
                    <div '.$status.' role="progressbar" aria-valuenow="'.$done.'" aria-valuemin="0" aria-valuemax="100" style="width: '.$done.'%"></div>
                </div>';
    }

    function create_tooltip($name) {
        return '	<div class="texte" style="margin: 0px;"
                    data-bs-toggle="popoverTooltip" data-bs-placement="bottom"
                    data-bs-html="true" data-bs-trigger="hover" >
                    <b>&nbsp;'. $name .'</b>
                </div>
                <div class="popper-content hide">&nbsp;'. $name .'</div>';
    }

    // Procesar comandos si se envía
    if ( ($HTTP_GET_VARS["command"] != "") && ($_SESSION["guest_login"] == 0) ) {
        foreach ( $HTTP_GET_VARS as $name => $val) {
            // this is file checkboxes
            if ( (strlen($name) == 32) and ($val == "on") ) {
                amule_do_download_cmd($name, $HTTP_GET_VARS["command"]);
            }
        }
        // check "filter-by-status" settings
        if ( $HTTP_GET_VARS["command"] == "filter") {
            $_SESSION["filter_status"] = $HTTP_GET_VARS["status"];
            $_SESSION["filter_cat"] = $HTTP_GET_VARS["category"];
        }
    }
    if ( $_SESSION["filter_status"] == "") $_SESSION["filter_status"] = "all";
    if ( $_SESSION["filter_cat"] == "") $_SESSION["filter_cat"] = "all";
    
    $countSize = 0;
    $countCompleted = 0;
    $countSpeed = 0;
    $downloads = amule_load_vars("downloads");
    $fakevar=0;
    $sort_order = $HTTP_GET_VARS["sort"];

    if ( $sort_order == "" ) {
        $sort_order = $_SESSION["download_sort"];
    } else {
        if ( $_SESSION["download_sort_reverse"] == "" ) {
            $_SESSION["download_sort_reverse"] = 0;
        } else {
            if ( $HTTP_GET_VARS["sort"] != '') {
                $_SESSION["download_sort_reverse"] = !$_SESSION["download_sort_reverse"];
            }
        }
    }
    $sort_reverse = $_SESSION["download_sort_reverse"];
    if ( $sort_order != "" ) {
        $_SESSION["download_sort"] = $sort_order;
        usort(&$downloads, "my_cmp");
    }
    // Prepare categories index array
    $cats = amule_get_categories();
    foreach($cats as $i => $c) {
        $cat_idx[$c] = $i;
    }

    // Generar HTML de la tabla Download
    $downloadRows = '';
    foreach ($downloads as $file) {
        $filter_status_result = ($_SESSION["filter_status"] == "all") or
            ($_SESSION["filter_status"] == StatusString($file));

        $filter_cat_result = ($_SESSION["filter_cat"] == "all") or
            ($cat_idx[ $_SESSION["filter_cat"] ] == $file->category);

        if ( $filter_status_result and $filter_cat_result) {
            $downloadRows .= "<tr class='download-row'>";
            $downloadRows .= "<td class='texte' style='width: 20px; padding: 0.5rem;'><div class='checkbox download-checkbox' style='margin: 0px;'><input type='checkbox' name='".$file->hash."' ></div></td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte texte-full-name'><label>".create_tooltip($file->name)."</label></td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".CastToXBytes($file->size, $countSize)."</td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".CastToXBytes($file->size_done, $countCompleted)."&nbsp;(".((float)$file->size_done*100)/((float)$file->size)."%)</td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".(($file->speed > 0) ? (CastToXBytes($file->speed, $countSpeed) . "/s") : "-")."</td>";
            $downloadRows .= "<td style='font-size:12px;'><div>".create_prg_bar($file)."</div><div class='progress-bar-complex'>".$file->progress."</div></td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>";
            if ( $file->src_count_not_curr != 0 ) {
                $downloadRows .= $file->src_count - $file->src_count_not_curr . " / ";
            }
            $downloadRows .= $file->src_count . " ( " . $file->src_count_xfer . " ) ";
            if ( $file->src_count_a4af != 0 ) {
                $downloadRows .= "+ " . $file->src_count_a4af;
            }
            $downloadRows .= "</td>";
            $downloadRows .= "<td style='font-size:12px;' class='texte'>".StatusClass($file)."</td>";
            $downloadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".PrioString($file)."</td>";
            $downloadRows .= "</tr>";
        }
    }
    
    // Fila de totales para downloads
    $downloadTotalRow = '';
    if (count($downloads) > 0 and $countSize > 0) {
        $downloadTotalRow = "<tr>";
        $downloadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;text-align: right;padding-right: 20px;'>Total</td>";
        $downloadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".CastToXBytes($countSize, $fakevar)."</td>";
        $downloadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".CastToXBytes($countCompleted, $fakevar)."&nbsp;(".($countSize > 0 ? ((float)$countCompleted*100)/((float)$countSize) : "0")."%)</td>";
        $downloadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".($countSpeed > 0 ? (CastToXBytes($countSpeed, $fakevar) . "/s" ) : "")."</td>";
        $downloadTotalRow .= "<td style='padding-bottom:0;'></td>";
        $downloadTotalRow .= "<td style='padding-bottom:0;'></td>";
        $downloadTotalRow .= "<td style='padding-bottom:0;'></td>";
        $downloadTotalRow .= "<td style='padding-bottom:0;'></td>";
        $downloadTotalRow .= "</tr>";
    }

    // Generar HTML de la tabla Upload
    function CastToXBytesUpload($size, &$count) {
        $count += $size;
        if ( $size < 1024 ) {
            $result = $size . " b";
        } elseif ( $size < 1048576 ) {
            $result = ($size / 1024.0) . " kb";
        } elseif ( $size < 1073741824 ) {
            $result = ($size / 1048576.0) . " mb";
        } else {
            $result = ($size / 1073741824.0) . " gb";
        }
        return $result;
    }

    function create_tooltip_upload($name) {
        return '	<div class="texte" style="margin: 0px;"
                    data-bs-toggle="popoverTooltip" data-bs-placement="bottom"
                    data-bs-html="true" data-bs-trigger="hover" >
                    <b>&nbsp;'. $name .'</b>
                </div>
                <div class="popper-content hide">&nbsp;'. $name .'</div>';
    }

    $countUploadDimension = 0;
    $countDownloadDimension = 0;
    $countSpeedUpload = 0;
    $uploads = amule_load_vars("uploads");
    $fakevar=0;

    $uploadRows = '';
    if ($uploads) {
        foreach ($uploads as $file) {
            $uploadRows .= "<tr>";
            $uploadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte texte-full-name'><b>".create_tooltip_upload($file->name)."</b></td>";
            $uploadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".$file->user_name."</td>";
            $uploadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".CastToXBytesUpload($file->xfer_up, $countUploadDimension)."</td>";
            $uploadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".CastToXBytesUpload($file->xfer_down, $countDownloadDimension)."</td>";
            $uploadRows .= "<td style='font-size:12px;color:#f5f5f5' class='texte'>".(($file->xfer_speed > 0) ? (CastToXBytesUpload($file->xfer_speed, $countSpeedUpload) . "/s") : "")."</td>";
            $uploadRows .= "</tr>";
        }
    }

    // Fila de totales para uploads
    $uploadTotalRow = '';
    if ($uploads && count($uploads) > 0) {
        $uploadTotalRow = "<tr>";
        $uploadTotalRow .= "<td style='padding-bottom:0;'></td>";
        $uploadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;text-align: right;padding-right: 20px;'>Total</td>";
        $uploadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".CastToXBytesUpload($countUploadDimension, $fakevar)."</td>";
        $uploadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".CastToXBytesUpload($countDownloadDimension, $fakevar)."</td>";
        $uploadTotalRow .= "<td style='font-size:12px;color:#c9c9c9;padding-bottom:0;'>".CastToXBytesUpload($countSpeedUpload, $fakevar) . "/s"."</td>";
        $uploadTotalRow .= "</tr>";
    }

    // Devolver HTML con ambas tablas (separadas por un marcador especial)
    echo "<!--DOWNLOAD_START-->" . $downloadRows . $downloadTotalRow . "<!--DOWNLOAD_END-->";
    echo "<!--UPLOAD_START-->" . $uploadRows . $uploadTotalRow . "<!--UPLOAD_END-->";
?>

