<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{ 

// Fetch categories and authors for filters
$catStmt = $dbh->prepare("SELECT id, CategoryName FROM tblcategory ORDER BY CategoryName");
$catStmt->execute();
$categories = $catStmt->fetchAll(PDO::FETCH_OBJ);

$authStmt = $dbh->prepare("SELECT id, AuthorName FROM tblauthors ORDER BY AuthorName");
$authStmt->execute();
$authors = $authStmt->fetchAll(PDO::FETCH_OBJ);

// Read filter inputs (GET)
$filterCat = isset($_GET['cat']) && $_GET['cat'] !== '' ? $_GET['cat'] : null;
$filterAuthor = isset($_GET['author']) && $_GET['author'] !== '' ? $_GET['author'] : null;
$search = isset($_GET['search']) && trim($_GET['search']) !== '' ? trim($_GET['search']) : null;

// Build SQL with optional WHERE clauses
$sql = "SELECT tblbooks.BookName,tblcategory.CategoryName,tblauthors.AuthorName,tblbooks.ISBNNumber,tblbooks.BookPrice,tblbooks.id as bookid,tblbooks.bookImage,tblbooks.isIssued,tblbooks.bookQty,  
               COUNT(tblissuedbookdetails.id) AS issuedBooks,
               COUNT(tblissuedbookdetails.RetrunStatus) AS returnedbook
        FROM tblbooks
        LEFT JOIN tblissuedbookdetails ON tblissuedbookdetails.BookId = tblbooks.id
        LEFT JOIN tblauthors ON tblauthors.id = tblbooks.AuthorId
        LEFT JOIN tblcategory on tblcategory.id = tblbooks.CatId
        WHERE 1=1";

$params = [];

if ($filterCat) {
    $sql .= " AND tblbooks.CatId = :cat";
    $params[':cat'] = $filterCat;
}
if ($filterAuthor) {
    $sql .= " AND tblbooks.AuthorId = :author";
    $params[':author'] = $filterAuthor;
}
if ($search) {
    $sql .= " AND (tblbooks.BookName LIKE :search OR tblauthors.AuthorName LIKE :search OR tblcategory.CategoryName LIKE :search OR tblbooks.ISBNNumber LIKE :search)";
    $params[':search'] = "%{$search}%";
}

$sql .= " GROUP BY tblbooks.id ORDER BY tblbooks.BookName";

$query = $dbh -> prepare($sql);
foreach ($params as $k => $v) {
    $query->bindValue($k, $v);
}
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Online Library Management System |  Issued Books</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- DATATABLE STYLE  -->
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
     <style>
    .header-line {
    font-weight:900;
    padding-bottom:25px;
    border-bottom:1px solid #eeeeee;
    text-transform:uppercase;
    color: #1e0460ff; /* add your color here */
}
.navbar-inverse {
    background-color: #3907ffff;
    border-color: transparent;
}

#menu-top a {
    color: #110551ff;
}

.filter-row { margin-bottom: 15px; }
</style>
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />

</head>
<body>
      <!------MENU SECTION START-->
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
    <div class="content-wrapper">
         <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">books LISTED</h4>
    </div>

            <div class="row filter-row">
                <div class="col-md-12">
                    <!-- Filters: category, author, search -->
                    <form class="form-inline" method="get" action="listed-books.php">
                        <div class="form-group">
                            <label for="cat">Genre</label>
                            <select name="cat" id="cat" class="form-control" style="margin-left:8px; margin-right:12px;">
                                <option value="">All Genres</option>
                                <?php foreach($categories as $c): ?>
                                    <option value="<?php echo htmlentities($c->id); ?>" <?php echo ($filterCat == $c->id) ? 'selected' : ''; ?>><?php echo htmlentities($c->CategoryName); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="author">Author</label>
                            <select name="author" id="author" class="form-control" style="margin-left:8px; margin-right:12px;">
                                <option value="">All Authors</option>
                                <?php foreach($authors as $a): ?>
                                    <option value="<?php echo htmlentities($a->id); ?>" <?php echo ($filterAuthor == $a->id) ? 'selected' : ''; ?>><?php echo htmlentities($a->AuthorName); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="search">Search</label>
                            <input type="text" name="search" id="search" value="<?php echo htmlentities($search); ?>" class="form-control" placeholder="title, author, ISBN" style="margin-left:8px; margin-right:12px;" />
                        </div>

                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="listed-books.php" class="btn btn-default" style="margin-left:8px;">Clear</a>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <!-- Advanced Tables -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                          Available Books 
                        </div>
                        <div class="panel-body">
                       

<?php if(count($results) > 0) {
foreach($results as $result)
{               ?>  

    <div class="col-md-4" style="height:350px;">

  <table class="table table-bordered">

     <tr>
        <td rowspan="2"><img src="admin/bookimg/<?php echo htmlentities($result->bookImage);?>" width="120"></td>
        <th>Book Name</th>
        <td><?php echo htmlentities($result->BookName);?></td>
    </tr>
    <tr>
        <th>Author</th>
        <td><?php echo htmlentities($result->AuthorName);?></td>
    </tr>
      <tr>
        <th>ISBN Number</th>
        <td colspan="2"><?php echo htmlentities($result->ISBNNumber);?></td>
    </tr>
       <tr>
        <th>Book Quantity</th>
        <td colspan="2"><?php echo htmlentities($result->bookQty);?></td>
    </tr>
     <tr>
        <th> Avaiable Book Quantity</th>
        <td colspan="2"><?php if ($result->issuedBooks == 0) {
        echo htmlentities($result->bookQty);
    } else{
 echo htmlentities($result->bookQty-($result->issuedBooks-$result->returnedbook));
    }?></td>
    </tr>
</table>
                                   
                                        

      
                            </div>
           

                                <?php $cnt=$cnt+1;} } else { ?>
                                    <div class="col-md-12">
                                        <p>No books found for the selected filters.</p>
                                    </div>
                                <?php } ?>  
                      
      
                            
                        </div>
                    </div>
                    <!--End Advanced Tables -->
                </div>
            </div>


            
    </div>
    </div>
    </div>

     <!-- CONTENT-WRAPPER SECTION END-->
  <?php include('includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="assets/js/bootstrap.js"></script>
    <!-- DATATABLE SCRIPTS  -->
    <script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="assets/js/custom.js"></script>

</body>
</html>
<?php } ?>