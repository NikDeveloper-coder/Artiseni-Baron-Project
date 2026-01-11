// Initialize SortableJS on the canvas
new Sortable(document.getElementById('canvas'), {
  animation: 150
});

// Add new block of given type
function addBlock(type) {
  const canvas = document.getElementById('canvas');

  const div = document.createElement('div');
  div.className = type === 'section' 
    ? 'block bg-gray-900 text-white p-4 rounded cursor-text w-full' 
    : 'block bg-white p-4 shadow rounded cursor-text w-full';
  
  div.setAttribute('contenteditable', 'true');
  div.dataset.type = type;
  div.innerText = type === 'section' ? 'New Section Block' : 'New Text Block';

  // Add delete button inside block
  const delBtn = document.createElement('button');
  delBtn.innerText = '×';
  delBtn.style.cssText = 'position:absolute;top:4px;right:8px;color:#f87171;font-weight:bold;border:none;background:none;cursor:pointer;font-size:18px;';
  delBtn.title = 'Delete Block';
  delBtn.onclick = function(e) {
    e.stopPropagation();
    e.target.parentElement.remove();
    closeStylePanel();
  };
  div.style.position = 'relative';
  div.appendChild(delBtn);

  // Default styles
  div.dataset.width = 'w-full';
  div.dataset.textAlign = 'text-left';
  div.dataset.bgColor = type === 'section' ? 'bg-gray-900' : 'bg-white';

  canvas.appendChild(div);
}

// Style Panel
const stylePanel = document.getElementById('stylePanel');
let selectedBlock = null;

document.getElementById('canvas').addEventListener('click', e => {
  if (e.target.classList.contains('block')) {
    selectedBlock = e.target;
    openStylePanel();
  }
});

function openStylePanel() {
  if (!selectedBlock) return;
  stylePanel.classList.remove('hidden');

  // Populate dropdowns with selected block's current styles
  document.getElementById('styleWidth').value = selectedBlock.dataset.width || 'w-full';
  document.getElementById('styleTextAlign').value = selectedBlock.dataset.textAlign || 'text-left';
  document.getElementById('styleBgColor').value = selectedBlock.dataset.bgColor || (selectedBlock.dataset.type === 'section' ? 'bg-gray-900' : 'bg-white');
}

function closeStylePanel() {
  stylePanel.classList.add('hidden');
  selectedBlock = null;
}

function applyStyles() {
  if (!selectedBlock) return;

  const width = document.getElementById('styleWidth').value;
  const textAlign = document.getElementById('styleTextAlign').value;
  const bgColor = document.getElementById('styleBgColor').value;

  // Remove old classes related to width, textAlign, bgColor
  selectedBlock.classList.remove('w-full', 'w-1/2', 'w-1/3');
  selectedBlock.classList.remove('text-left', 'text-center', 'text-right');
  selectedBlock.classList.remove('bg-white', 'bg-indigo-600', 'bg-gray-900');

  // Add new classes
  selectedBlock.classList.add(width, textAlign, bgColor);

  // Save styles in dataset for saving
  selectedBlock.dataset.width = width;
  selectedBlock.dataset.textAlign = textAlign;
  selectedBlock.dataset.bgColor = bgColor;
}

// Save the layout and content including styles into hidden input before submit
function saveLayout() {
  const layout = [];
  document.querySelectorAll('#canvas .block').forEach(el => {
    layout.push({
      type: el.dataset.type,
      content: el.innerText.replace('×', '').trim(),
      styles: {
        width: el.dataset.width || 'w-full',
        textAlign: el.dataset.textAlign || 'text-left',
        bgColor: el.dataset.bgColor || 'bg-white'
      }
    });
  });

  document.getElementById('layout').value = JSON.stringify(layout);
}
