<?php
include "../core/BooksController.php";
$booksC = new BooksC();

$query = isset($_GET['q']) ? $_GET['q'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$listemovie = $booksC->filterBooks($query, $sort);

foreach ($listemovie as $row) {
    ?>
    <tr>
        <td>
            <div class="media align-items-center">
                <div class="iq-movie">
                    <a href="javascript:void(0);"><img src="../uploads/<?php echo $row['imgB']; ?>" class="img-border-radius avatar-40 img-fluid" alt=""></a>
                </div>
                <div class="media-body text-white text-left ml-3">
                    <p class="mb-0"><?php echo $row['nomB']; ?></p>
                    <small><?php echo $row['type_name']; ?></small>
                </div>
            </div>
        </td>
        <td>
            <p><?php echo $row['DescB']; ?></p>
        </td>
        <td>
            <p><?php echo $row['UrlB']; ?></p>
        </td>
        <td>
            <p><?php echo $row['duree']; ?> min</p>
        </td>
        <td>
            <div class="flex align-items-center list-user-action">
                <a class="iq-bg-warning" data-toggle="tooltip" data-placement="top" title="" data-original-title="View" href="#"><i class="ri-eye-line"></i></a>
                <a class="iq-bg-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="edit_book.php?id=<?php echo $row['id']; ?>"><i class="ri-pencil-line"></i></a>
                <a class="iq-bg-primary" data-toggle="tooltip" data-placement="top" title="Delete" href="#" onclick="event.preventDefault(); if(confirm('Are you sure?')) document.getElementById('deleteForm_<?php echo $row['id']; ?>').submit();">
                    <i class="ri-delete-bin-line"></i>
                    <form id="deleteForm_<?php echo $row['id']; ?>" method="POST" action="handlers/delete_book_handler.php" style="display:none;">
                        <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                    </form>
                </a>
            </div>
        </td>
    </tr>
    <?php
}
?>




