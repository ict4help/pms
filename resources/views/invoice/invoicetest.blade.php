<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Drag-and-Drop Invoice Editor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        #canvas {
            position: relative;
            width: 800px;
            height: 1000px;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
            margin: 20px auto;
        }
        .draggable {
            position: absolute;
            padding: 5px 10px;
            background: #fff;
            border: 1px solid #ccc;
            cursor: move;
        }
        #fields-column {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 200px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #fff;
        }
        .field-item {
            padding: 8px 10px;
            margin-bottom: 5px;
            background-color: #e9ecef;
            border: 1px solid #ccc;
            cursor: grab;
        }
    </style>

        <!-- Add this CSS for delete button styling -->
    <style>
        .draggable {
            position: absolute;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: move;
        }

        .draggable .delete-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 16px;
            height: 16px;
            background: red;
            color: white;
            font-size: 12px;
            font-weight: bold;
            line-height: 16px;
            text-align: center;
            border-radius: 50%;
            cursor: pointer;
            display: none;
        }

        .draggable:hover .delete-btn {
            display: block;
        }

    </style>
</head>
<body>
    <div id="fields-column">
        <h5>Fields</h5>
        <!-- Bootstrap 5 Form Elements as Drag Items -->
        <div class="field-item" data-type="text" data-placeholder="Enter Customer Name">
            <input type="text" class="form-control" placeholder="Customer Name" disabled>
        </div>
        <div class="field-item" data-type="text" data-placeholder="Enter Invoice Number">
            <input type="text" class="form-control" placeholder="Invoice Number" disabled>
        </div>
        <div class="field-item" data-type="date">
            <input type="date" class="form-control" disabled>
        </div>
        <div class="field-item" data-type="number" data-placeholder="Enter Total Amount">
            <input type="number" class="form-control" placeholder="Total Amount" disabled>
        </div>
        <button id="save-btn" class="btn btn-sm btn-success">Save</button>
    </div>

    <div class="container">
        <h1 class="text-center my-4">Invoice Template Editor</h1>
        <div id="canvas"></div>
        
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/interact.js/1.10.11/interact.min.js"></script>
    <script>
        // Make fields draggable from the sidebar
        interact('.field-item').draggable({
            listeners: {
                start(event) {
                    const label = event.target.getAttribute('data-label');
                    // Clone the field and add it to the canvas
                    const clone = document.createElement('div');
                    clone.className = 'draggable';
                    clone.innerText = label;
                    clone.style.top = '100px';
                    clone.style.left = '100px';
                    clone.setAttribute('data-label', label);
                    clone.setAttribute('data-x', 0);
                    clone.setAttribute('data-y', 0);
                    document.getElementById('canvas').appendChild(clone);
                },
                move(event) {
                    const target = event.target;
                    const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                    const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

                    target.style.transform = `translate(${x}px, ${y}px)`;
                    target.setAttribute('data-x', x);
                    target.setAttribute('data-y', y);
                },
            },
        });

        // Make existing elements in the canvas draggable
        interact('#canvas .draggable').draggable({
            listeners: {
                move(event) {
                    const target = event.target;
                    const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                    const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

                    target.style.transform = `translate(${x}px, ${y}px)`;
                    target.setAttribute('data-x', x);
                    target.setAttribute('data-y', y);
                },
            },
        });

        // Save button event
        document.getElementById('save-btn').addEventListener('click', () => {
            const fields = Array.from(document.querySelectorAll('#canvas .draggable')).map(field => {
                const input = field.querySelector('input');
                return {
                    label: input.placeholder || '',
                    type: input.type || 'text',
                    top: field.offsetTop,
                    left: field.offsetLeft,
                    required: input.hasAttribute('required'),
                    default_value: input.value || null,
                };
            });

            // Send the fields to the server via POST
            fetch('/save-invoice-fields', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({ fields }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Fields saved successfully!');
                } else {
                    alert('Error saving fields.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving fields.');
            });
        });
    </script>

    <script>
        // Function to add a remove button
        function addRemoveButton(field) {
            const removeBtn = document.createElement('div');
            removeBtn.className = 'delete-btn';
            removeBtn.innerHTML = 'x';
            removeBtn.addEventListener('click', () => {
                field.remove(); // Remove the field from the canvas
            });
            field.appendChild(removeBtn);
            removeBtn.addEventListener('click', () => {
                if (confirm('Are you sure you want to remove this field?')) {
                    field.remove(); // Remove the field from the canvas
                }
            });
        }        

        // Make fields in the sidebar draggable
        interact('.field-item').draggable({
            listeners: {
                start(event) {
                    // Clone the dragged field
                    const fieldType = event.target.getAttribute('data-type');
                    const placeholder = event.target.getAttribute('data-placeholder');

                    // Create a new input element
                    const clone = document.createElement('div');
                    clone.className = 'draggable';
                    clone.style.top = '100px';
                    clone.style.left = '100px';
                    clone.setAttribute('data-x', 0);
                    clone.setAttribute('data-y', 0);

                    // Create the field based on type
                    let inputField;
                    if (fieldType === 'text' || fieldType === 'number') {
                        inputField = document.createElement('input');
                        inputField.type = fieldType;
                        inputField.className = 'form-control';
                        inputField.placeholder = placeholder;
                    } else if (fieldType === 'date') {
                        inputField = document.createElement('input');
                        inputField.type = 'date';
                        inputField.className = 'form-control';
                    }

                    // Add the input field and remove button to the clone
                    clone.appendChild(inputField);
                    addRemoveButton(clone);

                    // Add the clone to the canvas
                    document.getElementById('canvas').appendChild(clone);
                },
                move(event) {
                    // Prevent sidebar fields from being moved
                },
            },
        });

        // Make canvas fields draggable
        interact('#canvas .draggable').draggable({
            listeners: {
                move(event) {
                    const target = event.target;
                    const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                    const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

                    target.style.transform = `translate(${x}px, ${y}px)`;
                    target.setAttribute('data-x', x);
                    target.setAttribute('data-y', y);
                },
            },
        });
    </script>
</body>
</html>
