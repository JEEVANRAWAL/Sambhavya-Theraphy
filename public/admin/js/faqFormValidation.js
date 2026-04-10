$(document).ready(function () {
  $("#faqForm").validate({
    ignore: [],
    rules: {
      question: {
        required: true,
        minlength: 3,
        maxlength: 100
      },
      answer: {
        required: true
      }
    },
    messages: {
      question: {
        required: "Question is required",
        minlength: "Question must be at least 3 characters",
        maxlength: "Question cannot exceed 80 characters"
      },
      answer: {
        required: "Answer is required"
      }
    },
    errorElement: "span",
    errorClass: "text-danger fs-8",
  });

});
