<style scoped> 
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
.Be-a-TRU-btn {
    border-radius: 64px;
    background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
    display: inline-flex;
    padding: 13px 68px;
    justify-content: center;
    align-items: center;
    gap: 12px;
    color: #FFF;
    text-align: center;
    font-size: 15px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
    text-decoration: none;
    cursor: pointer;
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
}
.row {
    margin: 0;
}
.main {
    background-color: #ffffff;
    margin-bottom: 50px;
    transition: background-color 0.5s;
    border-radius: 0 0 48px 48px ;
    overflow: hidden;
}
body {
    font-style: normal;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
};
@media (max-width: 1024px) {
    .main {
        border-radius: 0 0 24px 24px ;
    }
}

  .filter-card {
      background-color: #e5e5e5;
      border-radius: 15px;
      padding: 20px;
      width: 300px;
    }

    .filter-title {
      color: #0077c9;
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
    }

    .btn-clear {
      background-color: #e3a72f;
      color: black;
      border: none;
      border-radius: 20px;
      width: 200%;
      padding: 10px;
      font-weight: bold;
       white-space: nowrap;        /* ➤ Huwag mag-wrap */
  overflow: hidden;           /* ➤ Itago lumalabas na text */
  text-overflow: ellipsis;    /* ➤ Palitan ng “...” kung sobra */
    }

    .btn-clear:hover {
      background-color: #cf9625;
    }

        .btn-search {
      background-color: #1368a6;
      color: rgb(255, 255, 255);
      border: none;
      border-radius: 20px;
      width: 200%;
      padding: 10px;
      font-weight: bold;
       white-space: nowrap;        /* ➤ Huwag mag-wrap */
  overflow: hidden;           /* ➤ Itago lumalabas na text */
  text-overflow: ellipsis;    /* ➤ Palitan ng “...” kung sobra */
    }

    .btn-search:hover {
        background-color: #ffffff;
      color: #1368a6;
    }
@media (max-width: 700px) {
    .btn-search {
          padding: 9px;
          
    }
    
    .btn-clear {
     padding: 9px;
    }
}
</style>