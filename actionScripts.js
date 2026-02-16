
// logic to make fields editable on run time.
const edit = async (event, elem) => {
  // event.stopPropagation();
  let updateButton = elem.nextElementSibling;
  let key = elem.parentElement.parentElement.getAttribute("key");
  elem.style.display = "none";
  updateButton.classList.remove("d-none");
  let dataNodes = elem.parentElement.parentElement.children;
  console.log(dataNodes);
  for (let child of dataNodes) {
    if (child.getAttribute("id") == "skip") {
      child.contentEditable = false;
    } else {
      child.contentEditable = true;
    }
  }
};

// logic to update the record
const update = async (event, elem) => {
  let key = elem.parentElement.parentElement.getAttribute("key");
  let dataNodes = elem.parentElement.parentElement.children;
  for (let child of dataNodes) {
    if (!child.getAttribute("id")) child.contentEditable = true;
  }

  let name = dataNodes[0].innerText;
  let dob = dataNodes[1].innerText;
  let age = dataNodes[2].innerText;
  let qualification = dataNodes[3].innerText;
  let mobile = dataNodes[4].innerText;
  let gender = dataNodes[5].innerText;
  let active = dataNodes[6].innerText;

  let form = new FormData();
  form.append("name", name);
  form.append("age", age);
  form.append("dob", dob);
  form.append("qualification", qualification);
  form.append("mobile", mobile);
  form.append("gender", gender);
  form.append("active", active);
  form.append("teacherId", key);
  try
  {

    const result = await fetch(
      "http://localhost:80/teacherData/recordUpdate.php",
      {
        method: "POST",
        body: form,
        headers: {
        // "Content-Type": "application/json",
      },
    }
    );
  }
  catch(e)
  {
    console.log(e);
  }
  };

  // logic to remove record from database
const  remove = async (event, elem) =>{
  event.stopPropagation();
   const  key = elem.parentElement.getAttribute("Key");
   const result = confirm("do you really wants to delete the record")
   let form = new FormData();
   form.append("key",key)
    if(result)
    {
        const result = await fetch("http://localhost:80/teacherData/recordDelete.php",{
            method:"POST",
            body:form,
            headers:{

            }
        })
        const data = await result.json();
        if(data.success)
        {
            window.location.reload();
        }
        else{
            alert("someting happened bad")
        }
    }
    else{
    }


}
