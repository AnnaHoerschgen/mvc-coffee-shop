<h2>Our Drinks Menu</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Size</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($beverages as $b): ?>
            <tr class="<?= $b['available'] ? 'available' : 'sold-out' ?>">
                <td><?= htmlspecialchars($b['name']) ?></td>
                <td><?= htmlspecialchars($b['size']) ?></td>
                <td>$<?= htmlspecialchars($b['price']) ?></td>
                <td><?= $b['available'] ? 'Available' : 'Sold Out' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
