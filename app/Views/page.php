<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Header Editor</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h1 class="text-2xl font-bold mb-4">Edit Header Block</h1>

<form id="headerForm">

  <label class="block mb-2 font-semibold">Logo Image URL</label>
  <input type="text" id="logoInput" class="border p-2 mb-4 w-full" />

  <label class="block mb-2 font-semibold">Site Title</label>
  <input type="text" id="titleInput" class="border p-2 mb-4 w-full" />

  <div id="navLinksContainer" class="mb-4">
    <label class="block mb-2 font-semibold">Navigation Links</label>
    <!-- Nav links form inputs here -->
  </div>

  <button type="button" id="addNavLinkBtn" class="bg-blue-600 text-white px-3 py-1 rounded mb-4">Add Nav Link</button>

  <label class="block mb-2 font-semibold">Background Color</label>
  <select id="bgColorInput" class="border p-2 mb-4 w-full">
    <option value="bg-transparent">Transparent</option>
    <option value="bg-white">White</option>
    <option value="bg-blue-900">Blue Dark</option>
  </select>

  <label class="block mb-2 font-semibold">Text Color</label>
  <select id="textColorInput" class="border p-2 mb-4 w-full">
    <option value="text-white">White</option>
    <option value="text-black">Black</option>
  </select>

  <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Save Header</button>
</form>

<hr class="my-6">

<h2 class="text-xl font-bold mb-4">Live Preview</h2>

<header id="headerPreview" class="fixed top-0 left-0 w-full z-50 px-6 py-2 flex justify-between items-center rounded-b-xl">
  <a href="#" class="flex items-center gap-3">
    <img id="previewLogo" src="" alt="Logo" class="h-10 w-auto" />
    <h1 id="previewTitle" class="text-3xl font-extrabold tracking-tight"></h1>
  </a>
  <nav id="previewNav" class="hidden md:flex space-x-8"></nav>
</header>

<script>
// Initial JSON data to load into the form (simulate fetching from DB)
const headerData = {
  "type": "header",
  "content": {
    "logo": "/assets/images/png/Logo CCB/Icon CCB White.png",
    "title": "Cuti Cuti Baron",
    "navLinks": [
      {"label": "Home", "url": "/"},
      {"label": "About Us", "url": "#about"},
      {"label": "Book Now", "url": "/packageBooking"},
      {"label": "Gallery", "url": "#gallery"}
    ]
  },
  "styles": {
    "bgColor": "bg-transparent",
    "textColor": "text-white"
  }
};

// Form elements
const logoInput = document.getElementById('logoInput');
const titleInput = document.getElementById('titleInput');
const navLinksContainer = document.getElementById('navLinksContainer');
const addNavLinkBtn = document.getElementById('addNavLinkBtn');
const bgColorInput = document.getElementById('bgColorInput');
const textColorInput = document.getElementById('textColorInput');
const headerPreview = document.getElementById('headerPreview');
const previewLogo = document.getElementById('previewLogo');
const previewTitle = document.getElementById('previewTitle');
const previewNav = document.getElementById('previewNav');

// Load initial data into form and preview
function loadForm(data) {
  logoInput.value = data.content.logo;
  titleInput.value = data.content.title;
  bgColorInput.value = data.styles.bgColor || 'bg-transparent';
  textColorInput.value = data.styles.textColor || 'text-white';

  // Clear nav links container then add each
  navLinksContainer.querySelectorAll('.nav-link-row').forEach(e => e.remove());
  data.content.navLinks.forEach((link, index) => {
    addNavLinkRow(link.label, link.url);
  });

  updatePreview();
}

// Add a nav link input row
function addNavLinkRow(label = '', url = '') {
  const div = document.createElement('div');
  div.classList.add('nav-link-row', 'flex', 'gap-2', 'mb-2');

  const labelInput = document.createElement('input');
  labelInput.type = 'text';
  labelInput.placeholder = 'Label';
  labelInput.value = label;
  labelInput.classList.add('border', 'p-1', 'flex-1');

  const urlInput = document.createElement('input');
  urlInput.type = 'text';
  urlInput.placeholder = 'URL';
  urlInput.value = url;
  urlInput.classList.add('border', 'p-1', 'flex-1');

  const delBtn = document.createElement('button');
  delBtn.type = 'button';
  delBtn.textContent = '×';
  delBtn.classList.add('bg-red-500', 'text-white', 'px-2', 'rounded');
  delBtn.onclick = () => {
    div.remove();
    updatePreview();
  };

  labelInput.oninput = updatePreview;
  urlInput.oninput = updatePreview;

  div.appendChild(labelInput);
  div.appendChild(urlInput);
  div.appendChild(delBtn);

  navLinksContainer.appendChild(div);
}

// Update the live preview header
function updatePreview() {
  previewLogo.src = logoInput.value;
  previewTitle.textContent = titleInput.value;

  // Update nav links
  previewNav.innerHTML = '';
  navLinksContainer.querySelectorAll('.nav-link-row').forEach(row => {
    const label = row.children[0].value.trim();
    const url = row.children[1].value.trim();
    if (label && url) {
      const a = document.createElement('a');
      a.href = url;
      a.textContent = label;
      a.className = "text-xl font-semibold hover:underline " + textColorInput.value;
      previewNav.appendChild(a);
    }
  });

  // Show nav only if links exist
  previewNav.style.display = previewNav.children.length > 0 ? 'flex' : 'none';

  // Update colors and bg
  headerPreview.className = `fixed top-0 left-0 w-full z-50 px-6 py-2 flex justify-between items-center rounded-b-xl ${bgColorInput.value} ${textColorInput.value}`;
}

// Add nav link on button click
addNavLinkBtn.addEventListener('click', () => addNavLinkRow());

// Form submit (simulate saving)
document.getElementById('headerForm').addEventListener('submit', e => {
  e.preventDefault();

  // Gather data from form
  const navLinks = [];
  navLinksContainer.querySelectorAll('.nav-link-row').forEach(row => {
    const label = row.children[0].value.trim();
    const url = row.children[1].value.trim();
    if (label && url) navLinks.push({label, url});
  });

  const savedData = {
    type: "header",
    content: {
      logo: logoInput.value,
      title: titleInput.value,
      navLinks
    },
    styles: {
      bgColor: bgColorInput.value,
      textColor: textColorInput.value
    }
  };

  alert("Saved JSON:\n\n" + JSON.stringify(savedData, null, 2));
  // TODO: Replace alert with actual AJAX save to your backend
});

// Load initial data on page load
loadForm(headerData);
</script>

</body>
</html>
