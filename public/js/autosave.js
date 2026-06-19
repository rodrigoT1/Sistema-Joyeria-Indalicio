var autosaveTimer = null;
var formModified = false;

function initAutosave(formId, saveUrl, fields) {
    var form = document.getElementById(formId);
    if (!form) return;

    fields.forEach(function(fieldName) {
        var input = form.querySelector('[name="' + fieldName + '"]');
        if (input) {
            input.addEventListener('input', function() {
                formModified = true;
                showAutosaveIndicator();
            });
        }
    });

    if (autosaveTimer) clearInterval(autosaveTimer);
    
    autosaveTimer = setInterval(function() {
        if (formModified) {
            autoSaveForm(formId, saveUrl, fields);
        }
    }, 10000);
}

function autoSaveForm(formId, saveUrl, fields) {
    var form = document.getElementById(formId);
    var data = {};

    fields.forEach(function(fieldName) {
        var input = form.querySelector('[name="' + fieldName + '"]');
        if (input) data[fieldName] = input.value;
    });

    data['_token'] = document.querySelector('meta[name="csrf-token"]').content;

    fetch(saveUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            formModified = false;
            showAutosaveIndicator(true);
        }
    })
    .catch(function(error) { console.error('Error:', error); });
}

function showAutosaveIndicator(success) {
    var indicator = document.getElementById('autosave-indicator');
    if (!indicator) {
        indicator = document.createElement('div');
        indicator.id = 'autosave-indicator';
        indicator.style.cssText = 'position:fixed; bottom:20px; right:20px; padding:8px 16px; border-radius:20px; font-size:12px; z-index:9999;';
        document.body.appendChild(indicator);
    }

    if (success) {
        indicator.innerHTML = 'Guardado automatico';
        indicator.style.background = '#28a745';
        indicator.style.color = 'white';
        setTimeout(function() { indicator.remove(); }, 2000);
    } else {
        indicator.innerHTML = 'Pendiente de guardar...';
        indicator.style.background = '#ffc107';
        indicator.style.color = '#856404';
    }
}