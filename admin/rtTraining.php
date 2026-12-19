<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

$forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ($_SERVER['REQUEST_SCHEME'] ?? (((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) ? 'https' : 'http'));
$forwardedHost = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost'));

if (strpos($forwardedProto, ',') !== false) {
	$forwardedProto = trim(explode(',', $forwardedProto)[0]);
}

if (strpos($forwardedHost, ',') !== false) {
	$forwardedHost = trim(explode(',', $forwardedHost)[0]);
}

$base_url = $forwardedProto . '://' . $forwardedHost;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link media="screen" href="<?= $base_url ?>/website/admin/css/styles.css" rel="stylesheet" type="text/css">
    <title>Bestandsbeheer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
        }
        #type-select, #file-list {
            margin-bottom: 20px;
        }
        button {
            margin-top: 10px;
        }
        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0;
            max-width:700px;
            padding:20px;
        }
        .file-item button {
            margin-left: 10px;
        }
        
    </style>
</head>
<body>
    <div class="row">
        <a class="blueButton" href="<?=$base_url?>/website/admin/login.php">Terug</a>
    </div>
    <h1>Bestandsbeheer</h1>
    <label for="type-select">Selecteer een type:</label>
    <select id="type-select">
        <option value="">-- Kies een type --</option>
        <option value="checklists">Checklists</option>
        <option value="maps">Maps</option>
    </select>

    <h2>Bestanden in de geselecteerde map</h2>
    <div id="file-list">
        <p>Selecteer eerst een type om bestanden te zien.</p>
    </div>

    <h2>Bestand uploaden</h2>
    <form id="upload-form">
        <input type="file" id="file-input" accept=".pdf">
        <button type="submit">Upload bestand</button>
    </form>

    <script>
        const apiUrl = "https://api.atc-comm.com/training-atc-comm-files.php"; // Pas dit aan naar jouw backend-URL
        const typeSelect = document.getElementById("type-select");
        const fileList = document.getElementById("file-list");
        const uploadForm = document.getElementById("upload-form");
        const fileInput = document.getElementById("file-input");

        // Haal bestanden op voor het geselecteerde type
        typeSelect.addEventListener("change", async () => {
            const selectedType = typeSelect.value;
            fileList.innerHTML = "<p>Bestanden laden...</p>";

            if (!selectedType) {
                fileList.innerHTML = "<p>Selecteer een type om bestanden te zien.</p>";
                return;
            }

            try {
                const response = await fetch(`${apiUrl}?type=${selectedType}`);
                const files = await response.json();

                if (response.ok) {
                    renderFileList(files, selectedType);
                } else {
                    fileList.innerHTML = `<p>Fout: ${files.error}</p>`;
                }
            } catch (error) {
                fileList.innerHTML = `<p>Kan bestanden niet laden: ${error.message}</p>`;
            }
        });

        // Render de lijst met bestanden
        function renderFileList(files, type) {
            if (files.length === 0) {
                fileList.innerHTML = "<p>Geen bestanden gevonden.</p>";
                return;
            }

            fileList.innerHTML = "";
            files.forEach(file => {
                const fileName = file.split("/").pop();
                const fileItem = document.createElement("div");
                fileItem.className = "file-item";

                const link = document.createElement("a");
                link.href = file;
                link.textContent = fileName;
                link.target = "_blank";

                const deleteButton = document.createElement("button");
                deleteButton.textContent = "Verwijderen";
                deleteButton.addEventListener("click", () => deleteFile(type, fileName));

                fileItem.appendChild(link);
                fileItem.appendChild(deleteButton);
                fileList.appendChild(fileItem);
            });
        }

        // Verwijder een bestand
        async function deleteFile(type, fileName) {
            if (!confirm(`Weet je zeker dat je ${fileName} wilt verwijderen?`)) return;

            try {
                const response = await fetch(`${apiUrl}`, {
                    method: "DELETE",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ type, filename: fileName }),
                });

                const result = await response.json();
                console.log(result);

                if (response.ok) {
                    alert(result.success);
                    typeSelect.dispatchEvent(new Event("change")); // Ververs de lijst
                } else {
                    alert(`Fout: ${result.error}`);
                }
            } catch (error) {
                alert(`Kan bestand niet verwijderen: ${error.message}`);
            }
        }

        // Upload een bestand
        uploadForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const selectedType = typeSelect.value;
            if (!selectedType) {
                alert("Selecteer een type voordat je een bestand uploadt.");
                return;
            }

            const file = fileInput.files[0];
            if (!file) {
                alert("Selecteer een bestand om te uploaden.");
                return;
            }

            const formData = new FormData();
            formData.append("type", selectedType);
            formData.append("file", file);

            try {
                const response = await fetch(apiUrl, {
                    method: "POST",
                    body: formData,
                });

                const result = await response.json();

                if (response.ok) {
                    alert(result.success);
                    fileInput.value = ""; // Reset het bestand
                    typeSelect.dispatchEvent(new Event("change")); // Ververs de lijst
                } else {
                    alert(`Fout: ${result.error}`);
                }
            } catch (error) {
                alert(`Kan bestand niet uploaden: ${error.message}`);
            }
        });
    </script>
</body>
</html>
