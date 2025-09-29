/**
 * Main JavaScript file for University Management System
 * Contains common functions and utilities
 */

// Utility functions
function showAlert(message, type = "info") {
  const alertDiv = document.createElement("div")
  alertDiv.className = `fixed top-4 right-4 p-4 rounded-md shadow-lg z-50 ${
    type === "success"
      ? "bg-green-50 text-green-800 border border-green-200"
      : type === "error"
        ? "bg-red-50 text-red-800 border border-red-200"
        : type === "warning"
          ? "bg-yellow-50 text-yellow-800 border border-yellow-200"
          : "bg-blue-50 text-blue-800 border border-blue-200"
  }`

  alertDiv.innerHTML = `
        <div class="flex items-center">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    `

  document.body.appendChild(alertDiv)

  // Auto remove after 5 seconds
  setTimeout(() => {
    if (alertDiv.parentElement) {
      alertDiv.remove()
    }
  }, 5000)
}

// Form validation
function validateForm(formId) {
  const form = document.getElementById(formId)
  const inputs = form.querySelectorAll("input[required], select[required]")
  let isValid = true

  inputs.forEach((input) => {
    if (!input.value.trim()) {
      input.classList.add("border-red-500")
      isValid = false
    } else {
      input.classList.remove("border-red-500")
    }
  })

  return isValid
}

// Confirm delete with custom styling
function confirmDelete(message) {
  return confirm(message)
}

// Format numbers
function formatNumber(num) {
  return new Intl.NumberFormat("id-ID").format(num)
}

// Initialize tooltips and other UI enhancements
document.addEventListener("DOMContentLoaded", () => {
  // Add loading states to forms
  const forms = document.querySelectorAll("form")
  forms.forEach((form) => {
    form.addEventListener("submit", () => {
      const submitBtn = form.querySelector('button[type="submit"]')
      if (submitBtn) {
        submitBtn.disabled = true
        submitBtn.innerHTML = "Loading..."

        // Re-enable after 3 seconds as fallback
        setTimeout(() => {
          submitBtn.disabled = false
          submitBtn.innerHTML = submitBtn.getAttribute("data-original-text") || "Submit"
        }, 3000)
      }
    })
  })

  // Store original button text
  const submitButtons = document.querySelectorAll('button[type="submit"]')
  submitButtons.forEach((btn) => {
    btn.setAttribute("data-original-text", btn.innerHTML)
  })
})
