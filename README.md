  <h1>Adoptoverse - PHP Pet Adoption Platform</h1>
    <p>Adoptoverse is a PHP-based web application connecting pet lovers with pets available for adoption. The platform has both admin and user functionalities, along with product and blog management.</p>

  <h2>Features</h2>
    <ul>
        <li><strong>Admin Side:</strong> Add pets, products, blogs, manage adoptions, view users and orders, approve or reject adoption requests, and monitor blog likes/comments.</li>
        <li><strong>User Side:</strong> Browse pets, categories, adoption listings, products, blogs; like or comment on blogs; fill adoption forms.</li>
        <li>Shopping cart functionality for products.</li>
        <li>Secure login and registration system.</li>
        <li>Responsive design for smooth browsing on desktops and mobile devices.</li>
    </ul>

 
<h2>Database Tables</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Table Name</th>
            <th>Columns</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>tbl_adoption</td>
            <td>aid, aname, acat, adesc, apic, age, breed</td>
        </tr>
        <tr>
            <td>tbl_adoption_request</td>
            <td>req_id, aid, fullname, email, phone, address, message, request_date, status</td>
        </tr>
        <tr>
            <td>tbl_blog</td>
            <td>blog_id, title, author, content, image, date_posted, comments_count</td>
        </tr>
        <tr>
            <td>tbl_blog_comments</td>
            <td>comment_id, blog_id, username, comment, comment_date</td>
        </tr>
        <tr>
            <td>tbl_breed</td>
            <td>b_id, bname, bdesc, bprice, bcat, bpic</td>
        </tr>
        <tr>
            <td>tbl_cat</td>
            <td>cat_id, cat_name, cat_image</td>
        </tr>
        <tr>
            <td>tbl_contact</td>
            <td>id, user_id, name, email, subject, message, created_at</td>
        </tr>
        <tr>
            <td>tbl_order</td>
            <td>oid, pid, pname, pic, status, qty, price, username</td>
        </tr>
        <tr>
            <td>tbl_product</td>
            <td>pid, pname, pdesc, pprice, pcat, ppic</td>
        </tr>
        <tr>
            <td>tbl_user</td>
            <td>user_id, username, email_id, mobile_no, profile, password</td>
        </tr>
    </tbody>
</table>

  <h2>Database Diagram</h2>
    <div class="diagram">
        <div class="table-box">
            <h3>tbl_user</h3>
            <p>Stores user details for login and profile.</p>
        </div>
        <div class="table-box">
            <h3>tbl_adoption</h3>
            <p>Pet adoption details.</p>
        </div>
        <div class="table-box">
            <h3>tbl_adoption_request</h3>
            <p>Links <code>tbl_user</code> & <code>tbl_adoption</code> for adoption requests.</p>
        </div>
        <div class="table-box">
            <h3>tbl_blog</h3>
            <p>Blog posts content.</p>
        </div>
        <div class="table-box">
            <h3>tbl_blog_comments</h3>
            <p>Links <code>tbl_user</code> & <code>tbl_blog</code> for comments.</p>
        </div>
        <div class="table-box">
            <h3>tbl_product</h3>
            <p>Products available for sale.</p>
        </div>
        <div class="table-box">
            <h3>tbl_order</h3>
            <p>Links <code>tbl_user</code> & <code>tbl_product</code> for purchase orders.</p>
        </div>
        <div class="table-box">
            <h3>tbl_breed</h3>
            <p>Breeds of pets.</p>
        </div>
        <div class="table-box">
            <h3>tbl_cat</h3>
            <p>Pet categories (Dog, Cat, etc.).</p>
        </div>
        <div class="table-box">
            <h3>tbl_contact</h3>
            <p>User contact queries.</p>
        </div>
    </div>

  <h2>Usage</h2>
    <ol>
        <li>Users can register or log in to browse pets, products, and blogs.</li>
        <li>Admins can log in to manage pets, products, blogs, orders, and users.</li>
        <li>Users can like/comment on blogs and submit adoption requests.</li>
        <li>Admins approve or reject adoption requests.</li>
    </ol>

  <h2>Technologies Used</h2>
    <ul>
        <li>PHP</li>
        <li>MySQL</li>
        <li>HTML, CSS, JS</li>
        <li>Bootstrap for responsive UI</li>
        <li>jQuery for dynamic functionality</li>
    </ul>

  <h2>Future Enhancements</h2>
    <ul>
        <li>Integration of payment options for products and adoption fees</li>
        <li>Home-based pet care services</li>
        <li>Veterinary doctor appointment and consultation features</li>
        <li>Advanced user profile management</li>
        <li>Push notifications for adoption updates and offers</li>
    </ul>

  <h2>Author</h2>
    <p>Developed by Heer Parikh</p>

  <h2>License</h2>
    <p>&copy; 2025 Heer Parikh. All rights reserved.</p>
