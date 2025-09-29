/**
 * JavaScript untuk Sistem Perkuliahan
 * Fungsi-fungsi umum dan interaktivitas
 */

// Konfirmasi hapus data
function confirmDelete(message = "Apakah Anda yakin ingin menghapus data ini?") {
  return confirm(message)
}

// Show/Hide modal
function showModal(modalId) {
  document.getElementById(modalId).classList.remove("hidden")
}

function hideModal(modalId) {
  document.getElementById(modalId).classList.add("hidden")
}

// Edit data - populate form dengan data yang akan diedit
function editData(data, formId) {
  const form = document.getElementById(formId)
  if (form) {
    Object.keys(data).forEach((key) => {
      const input = form.querySelector(`[name="${key}"]`)
      if (input) {
        input.value = data[key]
      }
    })
  }
}

// Reset form
function resetForm(formId) {
  document.getElementById(formId).reset()
}

// Show success/error messages
function showMessage(message, type = "success") {
  const alertClass =
    type === "success" ? "bg-green-100 text-green-700 border-green-300" : "bg-red-100 text-red-700 border-red-300"

  const alertDiv = document.createElement("div")
  alertDiv.className = `${alertClass} border px-4 py-3 rounded mb-4`
  alertDiv.innerHTML = `
        <span class="block sm:inline">${message}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
            <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    `

  const container = document.querySelector("main")
  container.insertBefore(alertDiv, container.firstChild)

  // Auto hide after 5 seconds
  setTimeout(() => {
    if (alertDiv.parentNode) {
      alertDiv.remove()
    }
  }, 5000)
}

// Initialize page
document.addEventListener("DOMContentLoaded", () => {
  // Check for URL parameters to show messages
  const urlParams = new URLSearchParams(window.location.search)

  if (urlParams.get("success")) {
    showMessage("Data berhasil ditambahkan!", "success")
  }

  if (urlParams.get("updated")) {
    showMessage("Data berhasil diupdate!", "success")
  }

  if (urlParams.get("deleted")) {
    showMessage("Data berhasil dihapus!", "success")
  }

  if (urlParams.get("error")) {
    showMessage("Terjadi kesalahan!", "error")
  }
})

// AJAX helper function
function makeAjaxRequest(url, method = "GET", data = null) {
  return fetch(url, {
    method: method,
    headers: {
      "Content-Type": "application/json",
    },
    body: data ? JSON.stringify(data) : null,
  })
    .then((response) => response.json())
    .catch((error) => {
      console.error("Error:", error)
      showMessage("Terjadi kesalahan pada server", "error")
    })
}
