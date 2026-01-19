document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('productForm');
    const tableBody = document.querySelector('#productTable tbody');
    const sumTotalEl = document.getElementById('sumTotal');
    const editIndexInput = document.getElementById('editIndex');

    // Load existing data on page load
    fetchData();

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        fetch('save.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            form.reset();
            editIndexInput.value = '';
            renderTable(data);
        });
    });

    function fetchData() {
        fetch('save.php', { method: 'POST' })
            .then(res => res.json())
            .then(data => renderTable(data));
    }

    function renderTable(data) {
        tableBody.innerHTML = '';
        let sumTotal = 0;
        data.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.productName}</td>
                <td>${item.quantity}</td>
                <td>${item.price.toFixed(2)}</td>
                <td>${item.datetime}</td>
                <td>${item.totalValue.toFixed(2)}</td>
                <td>
                    <button class="btn btn-sm btn-warning editBtn" data-index="${index}">Edit</button>
                </td>
            `;
            tableBody.appendChild(row);
            sumTotal += item.totalValue;
        });
        sumTotalEl.textContent = sumTotal.toFixed(2);

        // Add edit functionality
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                const i = this.getAttribute('data-index');
                const item = data[i];
                document.getElementById('productName').value = item.productName;
                document.getElementById('quantity').value = item.quantity;
                document.getElementById('price').value = item.price;
                editIndexInput.value = i;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    }
});
