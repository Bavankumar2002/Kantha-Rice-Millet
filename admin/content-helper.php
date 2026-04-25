<?php
// admin/content-helper.php
// Shared function for all content pages

function getContent(mysqli $conn, array $keys): array
{
    $result = [];
    foreach ($keys as $key) {
        $stmt = $conn->prepare("SELECT value FROM site_content WHERE `key`=?");
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $result[$key] = $r ? $r['value'] : '';
    }
    return $result;
}

function adminImg(string $path): string {
    if (!$path) return '';
    return str_starts_with($path, 'http') ? $path : SITE_URL . '/' . ltrim($path, '/');
}

function adminContentHeader(string $title, string $activeFile): void
{
    global $conn;
    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">';
    echo "<title>{$title} — Kantha Admin</title>";
    echo '<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="' . SITE_URL . '/assets/css/admin.css">';
    echo '</head><body><div class="cms-layout">';
    include __DIR__ . '/sidebar.php';
    echo '<div class="cms-main">';
    echo "<div class='cms-topbar'><button class='sidebar-toggle' onclick='toggleSidebar()'>☰</button><h2>{$title}</h2><div class='topbar-right'><a href='" . SITE_URL . "' target='_blank' style='color:var(--green-dark);font-size:13px;font-weight:700;text-decoration:none;'>🌐 View Site →</a></div></div>";
    echo '<div class="cms-body">';
}

function adminContentFooter(): void
{
    echo '</div></div></div>';
    echo '<script>
const SITE_URL = "' . SITE_URL . '";
function saveSection(btn, sectionId) {
    const form = document.getElementById(sectionId);
    const fd = new FormData();
    const fields = {};
    form.querySelectorAll("[name]").forEach(el => { 
        if (el.type === "file") {
            if (el.files[0]) fd.append(el.name, el.files[0]);
        } else {
            fields[el.name] = el.value; 
        }
    });
    fd.append("fields", JSON.stringify(fields));
    btn.textContent = "Saving..."; btn.disabled = true;
    fetch("save-content.php", {
        method: "POST",
        body: fd
    })
    .then(r=>r.json())
    .then(d=>{ btn.textContent=d.success?"✅ Saved!":"❌ Error"; btn.style.background=d.success?"#4caf50":"#c62828"; setTimeout(()=>{ btn.textContent="Save Changes"; btn.style.background=""; btn.disabled=false; },2500); })
    .catch(()=>{ btn.textContent="❌ Error"; btn.disabled=false; });
}
function previewImg(inputId, previewId) {
    let url = document.getElementById(inputId).value.trim();
    if (url && !url.startsWith("http")) {
        url = SITE_URL + "/" + url.replace(/^\/+/, "");
    }
    const prev = document.getElementById(previewId);
    if (!prev) return;
    prev.innerHTML = url ? `<img src="${url}" style="max-width:100%;max-height:100%;object-fit:contain;" onerror="this.parentNode.innerHTML=\'<span style=color:#aaa>Cannot load image</span>\'">` : \'<span style="color:#aaa;font-size:13px;">Image preview</span>\';
}
function previewFileField(input, previewId) {
    if(!input.files[0]) return;
    const prev = document.getElementById(previewId);
    if (!prev) return;
    const r=new FileReader();
    r.onload=e=>{ prev.innerHTML=`<img src="${e.target.result}" style="max-width:100%;max-height:100%;object-fit:contain;">`; };
    r.readAsDataURL(input.files[0]);
}
</script>';
    echo '</body></html>';
}
