let searchQuery = '';
let currentPage = 1;
const limit = 10;
let totalPages = 1;

async function loadCareers() {
  const token = Cookies.get('token');
  if (!token) {
    window.location.href = "login.php";
    return;
  }

  try {
    const apiUrl = `/backend/career/list.php?page=${currentPage}&limit=${limit}&search=${encodeURIComponent(searchQuery)}`;
    
    const response = await fetch(apiUrl, {
      headers: {
        'Authorization': `Bearer ${token}`
      }
    });

    if (response?.status === 401) {
      Cookies.remove('token');
      window.location.href = "login.php";
      return;
    }

    const result = await response?.json();
    const data = result.data?.data?.reverse() || [];
    totalPages = result.data?.totalPages || 1;

    const tableHead = document.getElementById('tableHead');
    const tableBody = document.getElementById('tableBody');
    const pagination = document.getElementById('pagination');
    
    tableHead.innerHTML = '';
    tableBody.innerHTML = '';
    pagination.innerHTML = '';

    if (data.length === 0) {
      tableBody.innerHTML = `<tr><td colspan="100%" class="text-center">No records found.</td></tr>`;
      return;
    }

    // Add headers
    const headers = Object.keys(data[0]).filter(key => key !== 'resume_path');
    headers?.push('Actions');

    headers.forEach(col => {
      const th = document?.createElement('th');
      th.textContent = col?.replace(/_/g, ' ').toLowerCase();
      tableHead?.appendChild(th);
    });

    // Add rows
    data.forEach(row => {
      const tr = document?.createElement('tr');
      headers?.forEach(col => {
        const td = document?.createElement('td');
        if (col === 'Actions') {
          if (row?.resume_path) {
            const viewBtn = document?.createElement('button');
            viewBtn.textContent = 'Resume';
            viewBtn.className = 'btn btn-primary btn-sm';
            viewBtn.onclick = () => {
              window.open(`/backend/career/uploads/${row.resume_path}`, '_blank');
            };
            td.appendChild(viewBtn);
          } else {
            td.textContent = '-';
          }
        } else {
          td.textContent = row[col] ?? '';
        }

        tr.appendChild(td);
      });

      tableBody.appendChild(tr);
    });

    // Pagination
    const prevBtn = document.createElement('button');
    prevBtn.textContent = '⟨ Prev';
    prevBtn.className = 'btn btn-outline-secondary btn-sm me-2';
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => {
      if (currentPage > 1) {
        currentPage--;
        loadCareers();
      }
    };

    const nextBtn = document.createElement('button');
    nextBtn.textContent = 'Next ⟩';
    nextBtn.className = 'btn btn-outline-secondary btn-sm';
    nextBtn.disabled = currentPage >= totalPages;
    nextBtn.onclick = () => {
      if (currentPage < totalPages) {
        currentPage++;
        loadCareers();
      }
    };

    pagination.appendChild(prevBtn);
    pagination.appendChild(nextBtn);

  } catch (err) {
    console.error("Fetch error:", err);
    alert("Something went wrong while loading data.");
  }
}

// 🔍 Search
document.getElementById('searchInput').addEventListener('input', function () {
  searchQuery = this.value.trim();
  currentPage = 1;
  loadCareers();
});

// 📄 PDF
document.getElementById('downloadPdfBtn').addEventListener('click', async () => {
  const table = document.getElementById('careerTable');
  const canvas = await html2canvas(table, { scale: 2 });

  const imgData = canvas.toDataURL('image/png');
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF('l', 'mm', 'a4');

  const imgProps = pdf.getImageProperties(imgData);
  const pdfWidth = pdf.internal.pageSize.getWidth();
  const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

  pdf.addImage(imgData, 'PNG', 10, 10, pdfWidth - 20, pdfHeight);
  pdf.save('career_list.pdf');
});

// 🚀 Init
window.addEventListener('DOMContentLoaded', loadCareers);
