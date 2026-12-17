const limits = { nombre: 120, email: 254, mensaje: 2000 }
const emailPattern = /^[^\s@]+@[^\s@.]+(?:\.[^\s@.]+)+$/

function validate(data, emailField) {
  const errors = {}

  if (!data.nombre) errors.nombre = 'Ingresa tu nombre.'
  else if (Array.from(data.nombre).length > limits.nombre) {
    errors.nombre = 'El nombre puede tener hasta 120 caracteres.'
  }

  if (!emailPattern.test(data.email) || emailField.validity.typeMismatch || data.email.length > limits.email) {
    errors.email = 'Ingresa un correo electrónico válido.'
  }

  if (!data.mensaje) errors.mensaje = 'Escribe un mensaje.'
  else if (Array.from(data.mensaje).length > limits.mensaje) {
    errors.mensaje = 'El mensaje puede tener hasta 2000 caracteres.'
  }

  return errors
}

for (const form of document.querySelectorAll('.leasein-contact [data-contact-form]')) {
  const fields = Object.fromEntries(Object.keys(limits).map((name) => [name, form.elements.namedItem(name)]))
  const tip = form.querySelector('[data-message-tip]')
  const count = form.querySelector('[data-counter]')
  const success = form.querySelector('[data-success]')
  const failure = form.querySelector('[data-failure]')
  const submit = form.querySelector('button[type="submit"]')

  function setStatus(element, message = '') {
    element.textContent = message
    element.hidden = !message
  }

  function showFieldError(name, message = '') {
    const error = form.querySelector(`[data-error="${name}"]`)
    fields[name].setAttribute('aria-invalid', String(Boolean(message)))
    setStatus(error, message)
  }

  function showErrors(errors) {
    for (const name of Object.keys(fields)) showFieldError(name, errors[name])

    const first = Object.keys(fields).find((name) => errors[name])
    if (first) fields[first].focus()
  }

  function updateMessage() {
    const length = Array.from(fields.mensaje.value).length
    count.textContent = `${length} / ${limits.mensaje}`
    tip.hidden = length === 0 || document.activeElement !== fields.mensaje
  }

  form.addEventListener('input', (event) => {
    const name = event.target.name
    if (!Object.hasOwn(fields, name)) return
    showFieldError(name)
    setStatus(success)
    setStatus(failure)
    if (name === 'mensaje') updateMessage()
  })

  fields.mensaje.addEventListener('focus', updateMessage)
  fields.mensaje.addEventListener('blur', updateMessage)

  form.addEventListener('submit', async (event) => {
    event.preventDefault()
    if (submit.disabled) return

    setStatus(success)
    setStatus(failure)
    const datos = Object.fromEntries(Object.entries(fields).map(([name, field]) => [name, field.value.trim()]))
    const errors = validate(datos, fields.email)
    showErrors(errors)
    if (Object.keys(errors).length) {
      setStatus(failure, 'Revisa los campos indicados.')
      return
    }

    submit.disabled = true
    submit.textContent = 'Enviando…'
    form.setAttribute('aria-busy', 'true')
    for (const field of Object.values(fields)) field.readOnly = true

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(datos),
        signal: AbortSignal.timeout(15000),
      })
      const body = await response.json()
      if (response.status === 422) {
        showErrors(body.errores ?? {})
        setStatus(failure, body.mensaje)
        return
      }
      if (response.status !== 201) {
        setStatus(failure, body.mensaje || 'No pudimos enviar tu mensaje. Intenta de nuevo.')
        return
      }
      form.reset()
      updateMessage()
      setStatus(success, body.mensaje)
    } catch {
      setStatus(failure, 'No pudimos confirmar el envío. Intenta de nuevo en unos minutos.')
    } finally {
      submit.disabled = false
      submit.innerHTML = 'Enviar <span aria-hidden="true">↗</span>'
      form.removeAttribute('aria-busy')
      for (const field of Object.values(fields)) field.readOnly = false
    }
  })
}
