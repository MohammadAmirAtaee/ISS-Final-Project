(function () {
  const form = document.getElementById('propertyForm');
  const photoRow = document.getElementById('photoRow');
  const districtInput = document.getElementById('districtInput');
  const submitBtn = document.getElementById('submitBtn');
  const successBanner = document.getElementById('successBanner');

  for (let i = 1; i <= 22; i += 1) {
    const option = document.createElement('option');
    option.value = String(i);
    option.textContent = 'ناحیه ' + i;
    districtInput.appendChild(option);
  }

  function bindPhotoInput(slot, input) {
    input.addEventListener('change', () => {
      const file = input.files[0];

      if (!file) {
        resetSlot(slot, input);
        return;
      }

      if (!file.type.startsWith('image/')) {
        alert('لطفاً فقط عکس انتخاب کنید.');
        resetSlot(slot, input);
        return;
      }

      if (file.size > 3 * 1024 * 1024) {
        alert('حجم هر عکس بهتر است کمتر از ۳MB باشد.');
        resetSlot(slot, input);
        return;
      }

      slot.classList.add('filled');
      slot.replaceChildren();

      const fileName = document.createElement('span');
      fileName.textContent = file.name;

      const removeButton = document.createElement('button');
      removeButton.type = 'button';
      removeButton.className = 'photo-remove';
      removeButton.setAttribute('aria-label', 'حذف عکس');
      removeButton.textContent = '×';

      slot.append(fileName, removeButton);
      slot.appendChild(input);
      removeButton.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        resetSlot(slot, input);
      });
    });
  }

  function resetSlot(slot, input) {
    input.value = '';
    slot.classList.remove('filled');
    slot.replaceChildren();

    const label = document.createElement('span');
    label.textContent = 'عکس شماره ' + slot.dataset.slot;

    slot.appendChild(label);
    slot.appendChild(input);
  }

  document.querySelectorAll('.photo-slot').forEach((slot) => {
    bindPhotoInput(slot, slot.querySelector('input'));
  });

  function bindChoice(selector, multi = false) {
    document.querySelectorAll(selector).forEach((item) => {
      item.addEventListener('click', () => {
        if (!multi) {
          item.parentElement
            .querySelectorAll(selector.split(' ').pop())
            .forEach((choice) => choice.classList.remove('active'));
        }

        item.classList.toggle('active', multi ? item.querySelector('input').checked : true);
        updateConditionalFields();
      });
    });
  }

  bindChoice('#typeGroup .pill');
  bindChoice('#categoryGroup .pill');
  document.querySelectorAll('#featuresGroup .feature').forEach((item) => {
    item.addEventListener('click', () => {
      setTimeout(() => item.classList.toggle('active', item.querySelector('input').checked), 0);
    });
  });

  const deedTypeField = document.getElementById('deedTypeField');
  const deedTypeInputs = document.querySelectorAll('input[name="deed_type"]');
  deedTypeInputs.forEach((input) => input.addEventListener('change', () => {
    if (!input.checked) return;
    deedTypeInputs.forEach((other) => { if (other !== input) other.checked = false; });
    deedTypeInputs.forEach((item) => item.closest('.pill')?.classList.toggle('active', item.checked));
  }));
  const floorsField = document.getElementById('floorsField');
  const roomsField = document.getElementById('roomsField');
  const floorNumberField = document.getElementById('floorNumberField');
  const mortgageRentField = document.getElementById('mortgageRentField');

  function chosen(name) {
    return document.querySelector('input[name="' + name + '"]:checked');
  }

  function setDisabled(field, disabled) {
    field.querySelectorAll('input, select, textarea').forEach((input) => {
      input.disabled = disabled;
    });
  }

  function updateConditionalFields() {
    const type = chosen('deal_type')?.value;
    const category = chosen('property_category')?.value;
    const sale = type === 'فروشی' || type === 'ÙØ±ÙˆØ´ÛŒ';
    const mortgage = type === 'گرویی';

    if (mortgageRentField) {
      mortgageRentField.style.display = mortgage ? '' : 'none';
      setDisabled(mortgageRentField, !mortgage);
      if (!mortgage) document.getElementById('mortgageRentInput').value = '';
    }

    if (deedTypeField) {
      deedTypeField.style.display = sale ? '' : 'none';
      setDisabled(deedTypeField, !sale);
      if (!sale) deedTypeField.querySelectorAll('input').forEach((input) => { input.checked = false; });
    }

    const showBuildingFields = category !== 'دکان';
    // تعداد منزل برای همه دسته‌ها (حتی دکان و زمین) همیشه قابل مشاهده است.
    const showFloorsField = true;
    floorsField.style.display = showFloorsField ? '' : 'none';
    roomsField.style.display = showBuildingFields ? '' : 'none';
    floorNumberField.style.display = showBuildingFields ? '' : 'none';
    setDisabled(floorsField, !showFloorsField);
    [roomsField, floorNumberField].forEach((field) => setDisabled(field, !showBuildingFields));

    if (!showBuildingFields) {
      document.getElementById('roomsInput').value = '';
      document.getElementById('floorNumberInput').value = '';
      floorsField.classList.remove('invalid');
      roomsField.classList.remove('invalid');
      floorNumberField.classList.remove('invalid');
    }
  }

  updateConditionalFields();

  function setInvalid(el, invalid) {
    if (el) el.classList.toggle('invalid', invalid);
  }

  function requireValue(id) {
    const el = document.getElementById(id);
    const field = el.closest('.field');
    const bad = !el.value || (el.type === 'number' && Number(el.value) < Number(el.min || 0));
    setInvalid(field, bad);
    return !bad;
  }

  function phoneOk(value) {
    return /^[\d۰-۹\s+()-]{8,}$/.test(value);
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    let valid = true;
    successBanner.classList.remove('show');

    const filled = document.querySelectorAll('.photo-slot.filled').length;
    photoRow.classList.toggle('invalid', filled < 3);
    if (filled < 3) valid = false;

    const type = chosen('deal_type');
    const category = chosen('property_category');
    setInvalid(document.getElementById('typeGroup').closest('.field'), !type);
    setInvalid(document.getElementById('categoryGroup').closest('.field'), !category);
    if (!type || !category) valid = false;

    ['titleInput', 'areaInput', 'provinceInput', 'districtInput', 'stationInput'].forEach((id) => {
      if (!requireValue(id)) valid = false;
    });

    [
      ['roomsInput', roomsField],
      ['floorsInput', floorsField],
      ['floorNumberInput', floorNumberField],
    ].forEach(([id, field]) => {
      if (field.style.display === 'none') {
        setInvalid(field, false);
        return;
      }

      const el = document.getElementById(id);
      const bad = el.value !== '' && Number(el.value) < Number(el.min || 0);
      setInvalid(field, bad);
      if (bad) valid = false;
    });

    const sale = type?.value === 'فروشی' || type?.value === 'ÙØ±ÙˆØ´ÛŒ';
    if (sale) {
      const deed = chosen('deed_type');
      setInvalid(deedTypeField, !deed);
      if (!deed) valid = false;
    } else if (!requireValue('priceInput')) {
      valid = false;
    }

    if (!valid) {
      const first = document.querySelector('.invalid, .photo-row.invalid');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'در حال ارسال...';
    HTMLFormElement.prototype.submit.call(form);
  });
})();
