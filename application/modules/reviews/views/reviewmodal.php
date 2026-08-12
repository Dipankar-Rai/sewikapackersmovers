<div class="modal fade custom-modal" id="rvwmdl" tabindex="-1" aria-labelledby="rvwmdlLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content review-modal-content gw-review-modal-content">
      <div class="modal-header justify-content-between">
        <h5 class="modal-title text-white" id="rvwmdlLabel">Leave us Feedback, Suggestion, or Complaints</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="reviewsform" method="post" enctype="multipart/form-data" novalidate>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-icon">
                <i class="far fa-user"></i>
                <input type="text" class="form-control" name="name" placeholder="Full Name" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-icon">
                <i class="far fa-envelope"></i>
                <input type="email" class="form-control" name="email" placeholder="Email Address" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-icon">
                <i class="far fa-comment"></i>
                <input type="text" class="form-control" name="title" placeholder="Review Title">
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label text-white d-block">Ratings</label>
              <div class="rating">
                <input type="radio" name="stars" value="5" id="rating-5"><label for="rating-5" title="5 stars"></label>
                <input type="radio" name="stars" value="4" id="rating-4"><label for="rating-4" title="4 stars"></label>
                <input type="radio" name="stars" value="3" id="rating-3"><label for="rating-3" title="3 stars"></label>
                <input type="radio" name="stars" value="2" id="rating-2"><label for="rating-2" title="2 stars"></label>
                <input type="radio" name="stars" value="1" id="rating-1"><label for="rating-1" title="1 star"></label>
              </div>
            </div>
            <div class="col-12">
              <div class="form-icon">
                <i class="far fa-comments"></i>
                <textarea class="form-control" name="desc" rows="3" placeholder="Write Your Experience"></textarea>
              </div>
            </div>
            <div class="col-12">
              <label for="image" class="form-label text-white">Add Image <small>(optional)</small></label>
              <input type="file" name="img" class="form-control" id="image">
            </div>
            <div class="col-12 text-center">
              <div id="result"></div>
              <button type="submit" id="submitbtn" class="btn btn-warning me-2">Submit <i class="far fa-paper-plane"></i></button>
              <button type="reset" onclick="$('#result').html('');" class="btn btn-outline-light">Clear <i class="far fa-trash-alt"></i></button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<style>
  /* =============================
   Greatway Review Modal Styles
============================= */

/* Modal content */
.gw-review-modal-content {
  background: #c64b4bff; /* Primary red background */
  color: #fff;
  border-radius: 10px;
  padding: 20px;
  font-family: 'Arial', sans-serif;
}

.gw-review-modal-content .modal-header {
  border-bottom: 1px solid rgba(255, 255, 255, 0.3);
  padding-bottom: 15px;
}

.gw-review-modal-content .modal-title {
  font-size: 1.25rem;
  font-weight: 700;
}

/* Form Inputs */
.gw-review-modal-content .form-control {
  background: rgba(255, 255, 255, 0.05) !important;
  border: 1px solid rgba(255, 255, 255, 0.3) !important;
  color: #fff !important;
  padding: 10px 12px 10px 35px;
  border-radius: 6px;
  width: 100%;
  transition: all 0.3s ease;
}

.gw-review-modal-content .form-control:focus {
  border-color: #fff;
  background: rgba(255, 255, 255, 0.1);
  box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
  outline: none;
}

/* Input icons */
.gw-review-modal-content .form-icon {
  position: relative;
}

.gw-review-modal-content .form-icon i {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #fff;
  font-size: 16px;
}

/* Textarea padding */
.gw-review-modal-content textarea.form-control {
  padding-left: 10px;
  resize: vertical;
}

/* Rating Stars */
.gw-review-modal-content .rating {
  display: flex;
  flex-direction: row-reverse;
  justify-content: flex-end;
  gap: 5px;
}

.gw-review-modal-content .rating input {
  display: none;
}

.gw-review-modal-content .rating label {
  font-size: 24px;
  color: #fff;
  cursor: pointer;
  transition: color 0.3s;
}

.gw-review-modal-content .rating input:checked ~ label,
.gw-review-modal-content .rating label:hover,
.gw-review-modal-content .rating label:hover ~ label {
  color: #ffdd00; /* Gold stars */
}

/* File input */
.gw-review-modal-content input[type="file"] {
  background: rgba(255, 255, 255, 0.05);
  color: #fff;
  border-radius: 6px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 5px;
}

/* Buttons */
.gw-review-modal-content .btn-warning {
  background: #ff4d4d;
  border: none;
  color: #fff;
  font-weight: 600;
  padding: 10px 20px;
  border-radius: 6px;
  transition: all 0.3s ease;
}

.gw-review-modal-content .btn-warning:hover {
  background: #e60000;
}

.gw-review-modal-content .btn-outline-light {
  border-color: #fff;
  color: #fff;
  transition: all 0.3s ease;
}

.gw-review-modal-content .btn-outline-light:hover {
  background: rgba(255, 255, 255, 0.1);
}

/* Responsive Adjustments */
@media (max-width: 991px) {
  .gw-review-modal-content {
    padding: 15px;
  }
  .gw-review-modal-content .modal-title {
    font-size: 1.1rem;
  }
  .gw-review-modal-content .rating label {
    font-size: 20px;
  }
}

@media (max-width: 575px) {
  .gw-review-modal-content {
    padding: 10px;
  }
  .gw-review-modal-content .form-control {
    padding-left: 30px;
  }
  .gw-review-modal-content .rating label {
    font-size: 18px;
  }
}

</style>
<script type="text/javascript">
    $(function() {
        $('#submitbtn').click(function(event) {
            event.preventDefault(); // Prevent the default form submission

            var formData = new FormData($('#reviewsform')[0]); // Create a FormData object with the form's data

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('reviews/review') ?>",
                data: formData,
                contentType: false, // Important for sending multipart/form-data
                processData: false, // Prevent jQuery from automatically transforming the data into a query string
                beforeSend: function() {
                    $('#result').html('<p style="color:red">Please wait...</p>');
                },
                success: function(data) {
                    $('#result').empty();
                    if (data.err === 0) {
                        $('#result').html("<div class='alert alert-success'><p style='color:green'>Success! Thank you for your review! We appreciate your feedback and will use it to improve our services..</p></div>");
                        $("#reviewsform").trigger('reset');
                    } else {
                        $('#result').html("<div class='alert alert-danger'>" + data.msg + "</div>");
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText); // Log the error to the console
                    $('#result').html('<div class="alert alert-danger">An error occurred while posting your review. Please try again later.</div>');
                }
            });
        });
    });
</script>