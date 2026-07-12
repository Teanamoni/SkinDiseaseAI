<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkinDiseaseAI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold text-primary">
            🩺 SkinDiseaseAI
        </h1>

        <h5 class="text-secondary">
            Sistem Klasifikasi Penyakit Kulit
        </h5>

        <p>
            MobileNetV2 + Class Weight
        </p>

    </div>

    <!-- Tentang Sistem -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h4>📖 Tentang Sistem</h4>

            <hr>

            <ul>

                <li>Dataset : <b>SkinDisNet</b></li>

                <li>Model : <b>MobileNetV2</b></li>

                <li>Metode : <b>Class Weight</b></li>

                <li>Jumlah Kelas : <b>6 Penyakit Kulit</b></li>

            </ul>

        </div>

    </div>

    <!-- Penyakit -->

    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h4>🦠 Jenis Penyakit Kulit</h4>

            <hr>

            <div class="row">

                <div class="col-md-6">

                    <h6>🟠 Atopic Dermatitis</h6>

                    <p>
                        Peradangan kulit kronis yang menyebabkan kulit kering, gatal, dan kemerahan.
                    </p>

                </div>

                <div class="col-md-6">

                    <h6>🟢 Contact Dermatitis</h6>

                    <p>
                        Peradangan kulit akibat kontak dengan zat tertentu seperti sabun, logam, atau bahan kimia.
                    </p>

                </div>

                <div class="col-md-6">

                    <h6>🔵 Eczema</h6>

                    <p>
                        Gangguan kulit yang menyebabkan rasa gatal, kemerahan, dan iritasi.
                    </p>

                </div>

                <div class="col-md-6">

                    <h6>🟣 Scabies</h6>

                    <p>
                        Penyakit kulit akibat tungau yang menyebabkan rasa gatal hebat.
                    </p>

                </div>

                <div class="col-md-6">

                    <h6>🟡 Seborrheic Dermatitis</h6>

                    <p>
                        Peradangan kulit pada area berminyak seperti kulit kepala dan wajah.
                    </p>

                </div>

                <div class="col-md-6">

                    <h6>🔴 Tinea Corporis</h6>

                    <p>
                        Infeksi jamur berbentuk lingkaran pada kulit tubuh.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Upload -->

    <div class="card shadow-sm">

        <div class="card-body">

            <h4>📤 Klasifikasi Gambar</h4>

            <hr>

            <input
                    type="file"
                    id="imageInput"
                    class="form-control"
                    accept="image/*">

            <br>

            <div class="text-center">

                <img
                        id="preview"
                        class="img-fluid rounded shadow"
                        style="display:none;">

            </div>

            <br>

            <button
                    class="btn btn-primary w-100"
                    onclick="predictImage()">

                Klasifikasikan

            </button>

            <br><br>

            <div id="loading" style="display:none;">

                <div class="spinner-border text-primary"></div>

                <p>Sedang menganalisis gambar...</p>

            </div>

            <div id="result" style="display:none;">

                <hr>

                <h4>📊 Hasil Prediksi</h4>

                <h5 id="prediction"></h5>

                <h6 id="confidence"></h6>

                <br>

                <h5>Top 3 Prediction</h5>

                <ul id="top3"></ul>

                <div class="alert alert-warning mt-3">

                    <b>Disclaimer</b><br>

                    Hasil ini merupakan klasifikasi berbasis AI dan bukan diagnosis medis.

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const preview=document.getElementById("preview");

document.getElementById("imageInput").onchange=function(){

const file=this.files[0];

preview.src=URL.createObjectURL(file);

preview.style.display="block";

}

async function predictImage(){

const file=document.getElementById("imageInput").files[0];

if(!file){

alert("Silakan pilih gambar.");

return;

}

document.getElementById("loading").style.display="block";

document.getElementById("result").style.display="none";

const formData=new FormData();

formData.append("image",file);

const response=await fetch("http://127.0.0.1:5000/predict",{

method:"POST",

body:formData

});

const data=await response.json();

document.getElementById("loading").style.display="none";

document.getElementById("result").style.display="block";

document.getElementById("prediction").innerHTML="Prediksi : <b>"+data.prediction+"</b>";

document.getElementById("confidence").innerHTML="Confidence : "+data.confidence+" %";

let html="";

data.top3.forEach(item=>{

html+="<li>"+item.class+" ("+item.confidence+"%)</li>";

});

document.getElementById("top3").innerHTML=html;

}

</script>

</body>

</html>