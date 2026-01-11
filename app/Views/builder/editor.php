<!DOCTYPE html>
<html lang="en">
<head>
  <title>Low-Code Builder with Styles</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
</head>
<body class="bg-gray-100 p-6">

<form method="post" action="/builder/save" onsubmit="saveLayout()">

  <input name="title" placeholder="Page title" class="border p-2 mb-4 w-full" required>

  <div class="mb-4 flex space-x-2">
    <button type="button" onclick="addBlock('text')" class="bg-blue-600 text-white px-3 py-1 rounded">Add Text Block</button>
    <button type="button" onclick="addBlock('section')" class="bg-green-600 text-white px-3 py-1 rounded">Add Section Block</button>
  </div>

  <!-- Canvas -->
  <div id="canvas" class="space-y-4 mb-4 min-h-[200px] bg-white p-4 rounded shadow">
    <!-- Blocks appear here -->
  </div>

  <input type="hidden" name="layout" id="layout">

  <button class="bg-indigo-600 text-white px-4 py-2 rounded" type="submit">
    Save Page
  </button>

</form>

<!-- Style Panel -->
<div id="stylePanel" class="fixed top-20 right-4 p-4 bg-white shadow rounded hidden w-48 z-50">
  <h3 class="font-bold mb-2">Block Styles</h3>

  <label class="block mb-2">
    Width:
    <select id="styleWidth" class="w-full border rounded p-1">
      <option value="w-full">Full</option>
      <option value="w-1/2">Half</option>
      <option value="w-1/3">Third</option>
    </select>
  </label>

  <label class="block mb-2">
    Text Align:
    <select id="styleTextAlign" class="w-full border rounded p-1">
      <option value="text-left">Left</option>
      <option value="text-center">Center</option>
      <option value="text-right">Right</option>
    </select>
  </label>

  <label class="block mb-4">
    Background:
    <select id="styleBgColor" class="w-full border rounded p-1">
      <option value="bg-white">White</option>
      <option value="bg-indigo-600">Indigo</option>
      <option value="bg-gray-900">Dark</option>
    </select>
  </label>

  <button type="button" onclick="applyStyles()" class="bg-indigo-600 text-white w-full py-1 rounded">Apply</button>
  <button type="button" onclick="closeStylePanel()" class="mt-2 w-full py-1 border rounded">Close</button>
</div>

<script src="/js/builder.js"></script>
</body>
</html>
