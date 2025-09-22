const form = document.getElementById('careerForm');
const toastEl = document.getElementById('toast');

form.addEventListener('submit', async (e) => {
  e.preventDefault();

  // Helper to get value
  const v = (name) => form.elements[name]?.value?.trim();

  // Required fields
  const requiredFields = [
    'first_name', 'last_name', 'email', 'mobile', 'graduation', 'gender', 'experience',
    'current_ctc', 'expected_ctc', 'notice_period', 'current_employer', 'skill_set',
    'current_location', 'resume_path'
  ];

  // Check required presence
  for (const f of requiredFields) {
    if (!v(f) && f !== 'resume_path') return toast(`Please fill: ${labelOf(f)}`, 'err');
  }

  // Email validation
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('email'))) {
    return toast('Invalid email format', 'err');
  }

  // Mobile validation
  if (!/^\d{10,15}$/.test(v('mobile'))) {
    return toast('Mobile must be 10–15 digits', 'err');
  }

  // Graduation year validation
  const grad = Number(v('graduation'));
  if (isNaN(grad) || grad < 1970 || grad > 2099) {
    return toast('Invalid graduation year', 'err');
  }

  // Positive numbers validation
  const exp = Number(v('experience'));
  const cctc = Number(v('current_ctc'));
  const ectc = Number(v('expected_ctc'));
  if ([exp, cctc, ectc].some(n => isNaN(n) || n < 0)) {
    return toast('Experience/CTC must be valid positive numbers', 'err');
  }

  // Resume validation
  const resumeInput = form.elements['resume_path'];
  if (!resumeInput) {
    return toast('Resume input not found', 'err');
  }
  const resume_path = resumeInput.files[0];
  if (!resume_path) {
    return toast('Please upload resume_path', 'err');
  }

  // Allowed file types
  const okTypes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
  ];
  if (!resume_path.type || !okTypes.includes(resume_path.type)) {
    return toast('Resume must be PDF/DOC/DOCX', 'err');
  }

  // File size limit (5MB)
  if (resume_path.size > 5 * 1024 * 1024) {
    return toast('Resume file size must be less than 5MB', 'err');
  }

  // Prepare form data
  const fd = new FormData();
  requiredFields.forEach(f => {
    if (f === 'resume_path') {
      fd.append(f, resume_path);
    } else {
      fd.append(f, v(f));
    }
  });

  try {
    const res = await fetch('/backend/career/career.php', {
      method: 'POST',
      body: fd
    });

    const data = await res.json();

    if (data.success) {
      toast('Submitted successfully!', 'ok');
      form.reset();
    } else {
      toast(data.message || 'Submission failed', 'err');
    }
  } catch (e) {
    toast('Network error. Try again.', 'err');
  }
});

function labelOf(name) {
  const map = {
    first_name: 'First Name',
    last_name: 'Last Name',
    email: 'Email',
    mobile: 'Mobile',
    graduation: 'Graduation Year',
    gender: 'Gender',
    experience: 'Experience',
    current_ctc: 'Current CTC',
    expected_ctc: 'Expected CTC',
    notice_period: 'Notice Period',
    current_employer: 'Current Employer',
    skill_set: 'Skill Set',
    current_location: 'Current Location',
    resume_path: 'Resume'
  };
  return map[name] || name;
}

function toast(msg, type = 'ok') {
  toastEl.textContent = msg;
  toastEl.style.backgroundColor = type === 'ok' ? '#2e7d32' : '#c62828';
  toastEl.classList.remove('show');
  void toastEl.offsetWidth; // trigger reflow
  toastEl.classList.add('show');
}
