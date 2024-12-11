import Swal from "sweetalert2";

export default {
  methods: {
    showSwal(options) {
      new Swal({
        toast: true,
        position: "top-right",
        iconColor: "white",
        width: options.width ? options.width : 300,
        text: options.message,
        customClass: {
          popup: options.type === "success" ? "bg-success" : "bg-danger",
          htmlContainer: "text-white",
        },
        showConfirmButton: false,
        showCloseButton: true,
        timer: options.type === "error" ? 5000 : 2000,
        timerProgressBar: true,
        didOpen: () => {          
          document.querySelector('.swal2-container').style.zIndex = 9999;
        },
      });
    },
  },
};
