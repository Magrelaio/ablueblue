<?php

if (isset($_GET['id']) && 0 < $_GET['id']) {
    $qry = $conn->query('SELECT * from `product_list` where id = \'' . $_GET['id'] . '\' ');

    if (0 < $qry->num_rows) {
        foreach ($qry->fetch_assoc() as $k => $v) {
            $$k = $v;
        }
    }
}
?>

<style>
    .can-toggle label .can-toggle__switch{
        height: 41.46px !important;
        margin-top:4px !important;
    }
    .can-toggle label .can-toggle__switch:before{
        height: 92%
    }
    .can-toggle label .can-toggle__switch:after{
    height: 92%
    }
	.tag.premiada {
		background-color: green !important;
	}
	.tag.ouro {
		background-color: #f2d007 !important;
	}
	.tag.coringa {
		background-color: black !important;
	}
	.tag.maior {
		background-color: #f20707 !important;
	}
	.tag.menor {
		background-color: #07f2f2 !important;
	}
    .tag {
        background-color: #7e3af2 !important;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        display: inline-block;
        margin: 0.25rem;
        color: #fff;
    }

    .tag .remove-tag {
        margin-left: 0.5rem;
        cursor: pointer;
    }

    .tag .remove-premio {
        margin-left: 0.5rem;
        cursor: pointer;
    }
	.tag .remove-tipo {
		margin-left: 0.5rem;
		cursor: pointer;
	}

</style>
<?php
echo '<style>' .
    "\r\n\t" .
    '.add_field,.add_field_,.can-toggle{margin-bottom:20px}.active-tab{border-bottom:none!important}.desconto,.ganhador{border:1px solid #e2e8f0;padding:10px;margin-bottom:20px}div#descontos{display:flex;flex-wrap:wrap}.grupo-desconto,.grupo-ganhador{margin-right:20px}span.discount-number{display:inline-block;border:1px solid #e2e8f0;border-radius:100%;width:25px;height:25px;text-align:center}.can-toggle{position:relative}.can-toggle *,.can-toggle :after,.can-toggle :before{box-sizing:border-box}.can-toggle input[type=checkbox]{opacity:0;position:absolute;top:0;left:0}.can-toggle input[type=checkbox]:checked~label .can-toggle__switch:before{content:attr(data-unchecked);left:0}.can-toggle label{cursor:pointer;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;position:relative;display:flex;align-items:center;font-size:14px}.can-toggle label .can-toggle__switch{position:relative;transition:background-color .3s cubic-bezier(0, 1, .5, 1);background:#848484;height:36px;flex:0 0 134px;border-radius:4px}.can-toggle label .can-toggle__switch:before{content:attr(data-checked);position:absolute;top:0;text-transform:uppercase;text-align:center;color:rgba(255,255,255,.5);left:67px;font-size:12px;line-height:36px;width:67px;padding:0 12px}.can-toggle label .can-toggle__switch:after{content:attr(data-unchecked);position:absolute;z-index:5;text-transform:uppercase;text-align:center;background:#fff;transform:translate3d(0,0,0);transition:transform .3s cubic-bezier(0, 1, .5, 1);color:#777;top:2px;left:2px;border-radius:2px;width:65px;line-height:32px;font-size:12px}.can-toggle input[type=checkbox]:focus~label .can-toggle__switch,.can-toggle input[type=checkbox]:hover~label .can-toggle__switch{background-color:#777}.can-toggle input[type=checkbox]:focus~label .can-toggle__switch:after,.can-toggle input[type=checkbox]:hover~label .can-toggle__switch:after{color:#5e5e5e;box-shadow:0 3px 3px rgba(0,0,0,.4)}.can-toggle input[type=checkbox]:hover~label{color:#6a6a6a}.can-toggle input[type=checkbox]:checked~label:hover{color:#55bc49}.can-toggle input[type=checkbox]:checked~label .can-toggle__switch{background-color:#70c767}.can-toggle input[type=checkbox]:checked~label .can-toggle__switch:after{content:attr(data-checked);color:#4fb743;transform:translate3d(65px,0,0)}.can-toggle input[type=checkbox]:checked:focus~label .can-toggle__switch,.can-toggle input[type=checkbox]:checked:hover~label .can-toggle__switch{background-color:#5fc054}.can-toggle input[type=checkbox]:checked:focus~label .can-toggle__switch:after,.can-toggle input[type=checkbox]:checked:hover~label .can-toggle__switch:after{color:#47a43d;box-shadow:0 3px 3px rgba(0,0,0,.4)}.can-toggle label .can-toggle__switch:hover:after{box-shadow:0 3px 3px rgba(0,0,0,.4)}svg#view-email,svg#view-phone{display:inline-block;margin-left:10px;cursor:pointer}img#loadlogo{max-width:96%;max-height:12em;object-fit:scale-down;object-position:center center;border-radius:6%}.imagens-campanha>label{margin:24px 0;line-height:initial!important}.imagens-campanha input[type=file]{display:block}.imagens-campanha .imageThumb{max-height:75px;border:2px solid #9027b0;padding:1px;cursor:pointer}.imagens-campanha .pip{display:inline-block;margin:10px 10px 0 0}.imagens-campanha .remove{display:block;text-align:center;cursor:pointer;margin-top:-20px}.imagens-campanha .remove svg{display:inline-block!important}span.add_image img{width:150px;cursor:pointer}span.remove-logo{display:block;cursor:pointer;width:35px;margin-top:10px}.image-container__box{background-color:#fff;border:1px dashed #9027b0;border-radius:2px;cursor:pointer;height:122px;margin-bottom:6px;margin-right:12px;margin-top:6px;text-align:center;width:160px}.box__icon{float:left;height:30px;margin-top:24px;width:100%}.box__main-text{color:#9027b0;float:left;font-size:16px;margin-top:5px;width:100%}.box__info-text{color:#9027b0;font-size:11px;line-height:2;margin-top:1px;width:100%}@media all and (max-width:40em){#tabs{flex-wrap:wrap}#tabs .mr-1{margin-bottom:15px}#descontos,#ganhadores{display:block!important}.grupo-desconto,.grupo-ganhador{margin-right:0}}' .
    "\r\n" .
    '</style>' .
    "\r\n" .
    '<main class="h-full pb-16 overflow-y-auto">' .
    "\r\n\t" .
    '<div class="container px-6 mx-auto grid">' .
    "\r\n\t\t" .
    '<h2' .
    "\r\n\t\t" .
    'class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200"' .
    "\r\n\t\t" .
    '>' .
    "\r\n\t\t";
echo isset($id) ? 'Atualizar campanha <a href="./?page=products/manage_product" id="create_new"><button class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">' . "\r\n\t\t" . 'Criar novo' . "\r\n\t\t" . '</button></a>' : 'Nova campanha';
echo ' ' .
    "\r\n\t" .
    '</h2>' .
    "\r\n\r\n\r\n\t" .
    '<div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">' .
    "\r\n\r\n\t\t" .
    '<div class="flex">' .
    "\r\n\t\t\t" .
    '<ul class="flex" id="tabs">' .
    "\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab1" class="bg-white dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700 active-tab">Dados</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab2" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Imagens</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab3" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Descontos</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab4" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Ranking de compradores</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab5" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Barra de progresso</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab6" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Ganhador</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t\t" .
    '<li class="mr-1">' .
    "\r\n\t\t\t\t\t" .
    '<a href="#tab7" class="dark:text-gray-300 dark:border-gray-600 dark:bg-gray-800 inline-block py-2 px-4 font-semibold border rounded-t text-gray-700">Cotas premiadas</a>' .
    "\r\n\t\t\t\t" .
    '</li>' .
    "\r\n\r\n\t\t\t" .
    '</ul>' .
    "\r\n\t\t" .
    '</div>' .
    "\r\n\r\n\r\n\r\n\t\t" .
    '<form action="" id="product-form">' .
    "\r\n\t\t\t" .
    '<input type="hidden" name ="id" value="';
echo isset($id) ? $id : '';
echo '">' . "\r\n\r\n\t\t\t" . '<div class="mt-4">' . "\r\n\t\t\t\t" . '<div id="tab1" class="tabcontent text-gray-700 dark:text-gray-400">' . "\r\n\r\n\t\t\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-2 mt-4">' . "\r\n\t\t\t\t\t" . '<label class="block text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Titulo</span>' . "\r\n\t\t\t\t\t\t" . '<input name="name" id="name" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t" . 'placeholder="Nome da campanha" value="';
echo isset($name) ? $name : '';
echo '"/>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t" . '<label class="block text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Subtitulo</span>' . "\r\n\t\t\t\t\t\t" . '<input name="subtitle" id="subtitle" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t" . 'placeholder="ex: CAMPANHA 21 HORAS" value="';
echo isset($subtitle) ? $subtitle : '';
echo '"/>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Descrição</span>' . "\r\n\t\t\t\t\t\t" . '<p style="font-size:13px;color: orange;font-style:italic;">Você pode utilizar tags html na descrição para uma melhor formatação</p>' . "\r\n\t\t\t\t\t\t" . '<textarea name="description" id="description" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" rows="6" placeholder="Descrição da campanha">';
echo isset($description) ? $description : '';
echo '</textarea>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t\t" . 'Tipo de Campanha' . "\r\n\t\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t\t" . '<select name="type_of_draw" id="type_of_draw" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">' . "\r\n\t\t\t\t\t\t\t" . '<option value="1" ';
echo isset($type_of_draw) && $type_of_draw == '1' ? 'selected' : '';
echo '>Automático</option>' . "\r\n\t\t\t\t\t\t\t" . '<option value="2" ';
echo isset($type_of_draw) && $type_of_draw == '2' ? 'selected' : '';
echo '>Números</option>' . "\r\n\t\t\t\t\t\t\t" . '<option value="3" ';
echo isset($type_of_draw) && $type_of_draw == '3' ? 'selected' : '';
echo '>Fazendinha</option>' . "\r\n\t\t\t\t\t\t\t" . '<option value="4" ';
echo isset($type_of_draw) && $type_of_draw == '4' ? 'selected' : '';
echo '>Fazendinha metade</option>' . "\r\n\t\t\t\t\t\t" . '</select>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-6 mt-4 qtd-select">' . "\r\n\t\t\t\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 1</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_1" id="qty_select_1" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="10" value="';
echo isset($qty_select_1) ? $qty_select_1 : 10;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 2</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_2" id="qty_select_2" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="20" value="';
echo isset($qty_select_2) ? $qty_select_2 : 20;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 3*</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_3" id="qty_select_3" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="50" value="';
echo isset($qty_select_3) ? $qty_select_3 : 50;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 4</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_4" id="qty_select_4" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="100" value="';
echo isset($qty_select_4) ? $qty_select_4 : 100;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 5</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_5" id="qty_select_5" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="200" value="';
echo isset($qty_select_5) ? $qty_select_5 : 200;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">' . "\r\n\t\t\t\t\t\t\t" . '<div>' . "\r\n\t\t\t\t\t\t\t\t" . '<p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Valor opção 6</p>' . "\r\n\t\t\t\t\t\t\t\t" . '<input name="qty_select_6" id="qty_select_6" type="number" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t\t" . 'placeholder="300" value="';
echo isset($qty_select_6) ? $qty_select_6 : 300;
echo '"/>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t" . '</div>' . "\r\n\r\n\r\n\t\t\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-6 mt-4">' . "\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm col-span-2">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Data e hora da campanha</span>' . "\r\n\t\t\t\t\t\t\t" . '<input style="width:100%" type="datetime-local" name="date_of_draw" id="date_of_draw" class="block mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" value="';
echo isset($date_of_draw) ? $date_of_draw : '';
echo '"/>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm ml-4">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Campanha privada?</span>' . "\t\r\n\t\t\t\t\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t\t\t\t\t" . '<input type="checkbox" name="private_draw" id="private_draw" ';
echo isset($private_draw) && $private_draw == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t\t\t\t\t" . '<label for="private_draw">' . "\r\n\t\t\t\t\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Destaque?</span>' . "\t\r\n\t\t\t\t\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t\t\t\t\t" . '<input type="checkbox" name="featured_draw" id="featured_draw" ';
echo isset($featured_draw) && $featured_draw == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t\t\t\t\t" . '<label for="featured_draw">' . "\r\n\t\t\t\t\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3 mt-4">' . "\r\n\r\n\t\t\t\t\t" . '<label class="block mt-4 text-sm qtd-numeros">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t\t" . 'Quantidade de números' . "\r\n\t\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t\t" . '<select name="qty_numbers" id="qty_numbers"' . "\r\n\t\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"' . "\r\n\t\t\t\t\t\t" . '>' . "\r\n\t\t\t\t\t\t" . '<option value="100" ';
echo isset($qty_numbers) && $qty_numbers == '100' ? 'selected' : '';
echo '>100 (Dezena 00 A 99)</option>' . "\r\n\t\t\t\t\t\t" .  '<option value="1000" ';
echo isset($qty_numbers) && $qty_numbers == '1000' ? 'selected' : '';
echo '>1.000 (Centena 000 A 999)</option>' . "\r\n\t\t\t\t\t\t" . '<option value="10000" ';
echo isset($qty_numbers) && $qty_numbers == '10000' ? 'selected' : '';
echo '>10.000 (Milhar 0000 9999)</option>' . "\r\n\t\t\t\t\t\t" . '<option value="100000" ';
echo isset($qty_numbers) && $qty_numbers == '100000' ? 'selected' : '';
echo '>100.000 (Dezena de milhar 00000 A 99999)</option>' . "\r\n\t\t\t\t\t\t" .'<option value="1000000" ';
echo isset($qty_numbers) && $qty_numbers == '1000000' ? 'selected' : '';
echo '>1.000.000 (Centena de milhar 000000 A 999999)</option>' . "\r\n\t\t\t\t\t\t" .  '<option value="10000000" ';
echo isset($qty_numbers) && $qty_numbers == '10000000' ? 'selected' : '';
echo '>10.000.000 (Milhão 0000000 A 9999999)</option>' . "\r\n\t\t\t\t\t" . '</select>' . "\r\n\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\r\n\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Valor por cota</span>' . "\r\n\t\t\t\t\t" . '<input name="price" id="price" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t" . 'placeholder="10,00" value="';
echo isset($price) ? $price : '';
echo '"/>' . "\r\n\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t" . 'Tempo para pagamento ' . "\r\n\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t" . '<select name="limit_order_remove" id="limit_order_remove" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"' . "\r\n\t\t\t\t\t" . '>' . "\r\n\t\t\t\t\t" . '<option value="">Selecione</option>' . "\r\n\t\t\t\t\t" . '<option value="0" ';
echo isset($limit_order_remove) && $limit_order_remove == 0 ? 'selected' : '';
echo '>Sem limite</option>' . "\r\n\t\t\t\t\t" . '<option value="15" ';
echo isset($limit_order_remove) && $limit_order_remove == 15 ? 'selected' : '';
echo '>15 minutos</option>' . "\r\n\t\t\t\t\t" . '<option value="30" ';
echo isset($limit_order_remove) && $limit_order_remove == 30 ? 'selected' : '';
echo '>30 minutos</option>' . "\r\n\t\t\t\t\t" . '<option value="45" ';
echo isset($limit_order_remove) && $limit_order_remove == 45 ? 'selected' : '';
echo '>45 minutos</option>' . "\r\n\t\t\t\t\t" . '<option value="60" ';
echo isset($limit_order_remove) && $limit_order_remove == 60 ? 'selected' : '';
echo '>60 minutos</option>' . "\r\n\t\t\t\t\t" . '<option value="120" ';
echo isset($limit_order_remove) && $limit_order_remove == 120 ? 'selected' : '';
echo '>2 horas</option>' . "\r\n\t\t\t\t\t" . '<option value="180" ';
echo isset($limit_order_remove) && $limit_order_remove == 180 ? 'selected' : '';
echo '>3 horas</option>' . "\r\n\t\t\t\t\t" . '<option value="240" ';
echo isset($limit_order_remove) && $limit_order_remove == 240 ? 'selected' : '';
echo '>4 horas</option>' . "\r\n\t\t\t\t" . '</select>' . "\r\n\t\t\t" . '</label>' . "\r\n\r\n\t\t\t" . '</div>' . "\r\n\r\n\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm qtd-minima">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Quantidade limite de compras por usuário</span>' . "\r\n\t\t\t\t\t" . '<input name="limit_orders" id="limit_orders"' . "\r\n\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t" . 'placeholder="1" value="';
echo isset($limit_orders) ? $limit_orders : '0';
echo '" />' . "\r\n\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm qtd-minima">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Quantidade mínima de números comprados por vez</span>' . "\r\n\t\t\t\t\t" . '<input name="min_purchase" id="min_purchase"' . "\r\n\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t" . 'placeholder="1" value="';
echo isset($min_purchase) ? $min_purchase : '1';
echo '" />' . "\r\n\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm qtd-maxima">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Quantidade máxima de números comprados por vez</span>' . "\r\n\t\t\t\t\t" . '<input name="max_purchase" id="max_purchase"' . "\r\n\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t" . 'placeholder="100" type="number" max="100000" value="';
echo isset($max_purchase) ? $max_purchase : '500';
echo '"' . "\t" . '/>' . "\r\n\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t" . '</div>' . "\r\n\r\n\t\t\t" . '<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t" . 'Status de exibição' . "\r\n\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t" . '<select name="status_display" id="status_display" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">' . "\r\n\t\t\t\t\t\t" . '<option value="1" ';
echo isset($status_display) && $status_display == 1 ? 'selected' : '';
echo '>Adquira já!</option>' . "\r\n\t\t\t\t\t\t" . '<option value="2" ';
echo isset($status_display) && $status_display == 2 ? 'selected' : '';
echo '>Corre que está acabando!</option>' . "\r\n\t\t\t\t\t\t" . '<option value="3" ';
echo isset($status_display) && $status_display == 3 ? 'selected' : '';
echo '>Aguarde a campanha!</option>' . "\r\n\t\t\t\t\t\t" . '<option value="4" ';
echo isset($status_display) && $status_display == 4 ? 'selected' : '';
echo '>Concluído</option>' . "\r\n\t\t\t\t\t\t" . '<option value="5" ';
echo isset($status_display) && $status_display == 5 ? 'selected' : '';
echo '>Em breve!</option>' . "\r\n\t\t\t\t\t\t" . '<option value="6" ';
echo isset($status_display) && $status_display == 6 ? 'selected' : '';
echo '>Aguarde o sorteio!</option>' . "\r\n\t\t\t\t\t" . '</select>' . "\r\n\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t" . 'Status da campanha' . "\r\n\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t" . '<select name="status" id="status" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">' . "\r\n\t\t\t\t\t\t" . '<option value="1" ';
echo isset($status) && $status == 1 ? 'selected' : '';
echo '>Ativo</option>' . "\r\n\t\t\t\t\t\t" . '<option value="2" ';
echo isset($status) && $status == 2 ? 'selected' : '';
echo '>Pausado</option>' . "\r\n\t\t\t\t\t\t" . '<option value="3" ';
echo isset($status) && $status == 3 ? 'selected' : '';
echo '>Finalizado</option>' .
    "\r\n\t\t\t\t\t" .
    '</select>' .
    "\r\n\t\t\t\t" .
    '</label>' .
    "\r\n\r\n\t\t\t" .
    '</div>' .
    "\r\n\r\n\r\n" .
    '</div>' .
    "\r\n\r\n" .
    '<div id="tab2" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' .
    "\r\n\t" .
    '<div class="imagens-campanha">' .
    "\r\n\t\t" .
    '<!-- Imagem principal -->' .
    "\r\n\t\t" .
    '<label class="pure-material-textfield-outlined">' .
    "\r\n\t\t\t" .
    '<label class="block mt-4 text-sm">' .
    "\r\n\t\t\t\t" .
    '<span class="text-gray-700 dark:text-gray-400">Imagem principal</span>' .
    "\t\r\n\t\t\t" .
    '</label>' .
    "\r\n\t\t\t" .
    '<div class="image-container__box dark:bg-gray-800 add-logo">' .
    "\r\n\t\t\t\t" .
    '<svg width="35" height="30" viewBox="0 0 35 30" xmlns="http://www.w3.org/2000/svg" class="box__icon">' .
    "\r\n\t\t\t\t\t" .
    '<path d="M3.502 3.4h5.11L12.02.09h10.222l3.407 3.31h5.111c1.882 0 3.408 1.481 3.408 3.309v19.856c0 1.828-1.526 3.31-3.408 3.31H3.502c-1.882 0-3.408-1.482-3.408-3.31V6.709c0-1.828 1.526-3.31 3.408-3.31zM17.13 8.364c-4.705 0-8.518 3.704-8.518 8.273 0 4.57 3.813 8.273 8.518 8.273 4.704 0 8.518-3.704 8.518-8.273 0-4.57-3.814-8.273-8.518-8.273zm0 3.309c2.823 0 5.11 2.222 5.11 4.964 0 2.741-2.287 4.964-5.11 4.964-2.823 0-5.111-2.223-5.111-4.964 0-2.742 2.288-4.964 5.11-4.964z" fill="#9027B0" fill-rule="evenodd"></path></svg>' .
    "\r\n\t\t\t\t\t" .
    '<span class="box__main-text">Adicionar Imagem</span>' .
    "\r\n\t\t\t\t\t" .
    '<span class="box__info-text"> JPG, GIF e PNG somente </span>' .
    "\r\n\t\t\t\t" .
    '</div>' .
    "\r\n\t\t\t\t" .
    '<input id="customFile1" accept=".gif, .jpg, .jpeg, .png" type="file" name="img" style="display:none;">' .
    "\r\n\t\t\t\t" .
    '<div class="show_logo" style="display:inline-block;">' .
    "\r\n\t\t\t\t\t" .
    '<img id="loadlogo" src="';
echo validate_image(isset($image_path) ? $image_path : '');
echo '" width="150" alt="Logo" />' .
    "\r\n\t\t\t\t\t" .
    '<span class="remove-logo">' .
    "\r\n\t\t\t\t\t\t" .
    '<svg width=\'25\' height=\'25\' viewBox=\'0 0 25 25\' xmlns=\'http://www.w3.org/2000/svg\' class=\'s\'><g transform=\'translate(.317)\' fill=\'none\' fill-rule=\'evenodd\'><rect fill=\'#323232\' opacity=\'.99\' width=\'24.503\' height=\'24.33\' rx=\'12.165\'></rect><path d=\'M12.266 11.134L7.992 6.86c-.301-.3-.783-.3-1.054 0-.3.299-.3.777 0 1.046l4.275 4.274-4.305 4.244c-.3.3-.3.778 0 1.047.301.298.783.298 1.054 0l4.304-4.245 4.275 4.245c.3.298.782.298 1.053 0 .271-.3.301-.778 0-1.047L13.32 12.18l4.274-4.244c.301-.3.301-.777 0-1.046-.27-.3-.752-.3-1.053-.03l-4.275 4.274z\' fill=\'#FFF\'></path></g></svg>' .
    "\r\n\t\t\t\t\t" .
    '</span>' .
    "\r\n\t\t\t\t" .
    '</div>' .
    "\r\n\t\t\t" .
    '</label>' .
    "\r\n\r\n\t\t\t" .
    '<!-- Fim imagem principal -->' .
    "\r\n\r\n\t\t\t" .
    '<!-- galeria -->' .
    "\r\n\t\t\t" .
    '<div class="galeria-imagens">' .
    "\r\n\t\t\t\t" .
    '<label class="block mt-4 text-sm">' .
    "\r\n\t\t\t\t\t" .
    '<span class="text-gray-700 dark:text-gray-400">Galeria de imagens</span>' .
    "\t\r\n\t\t\t\t" .
    '</label>' .
    "\r\n\t\t\t\t" .
    '<label class="pure-material-textfield-outlined" style="margin-top:5px;display:inline-block;">' .
    "\r\n\t\t\t\t\t" .
    '<span class="add_image">' .
    "\r\n\t\t\t\t\t\t" .
    '<div class="image-container__box dark:bg-gray-800">' .
    "\r\n\t\t\t\t\t\t\t" .
    '<svg width="35" height="30" viewBox="0 0 35 30" xmlns="http://www.w3.org/2000/svg" class="box__icon">' .
    "\r\n\t\t\t\t\t\t\t\t" .
    '<path d="M3.502 3.4h5.11L12.02.09h10.222l3.407 3.31h5.111c1.882 0 3.408 1.481 3.408 3.309v19.856c0 1.828-1.526 3.31-3.408 3.31H3.502c-1.882 0-3.408-1.482-3.408-3.31V6.709c0-1.828 1.526-3.31 3.408-3.31zM17.13 8.364c-4.705 0-8.518 3.704-8.518 8.273 0 4.57 3.813 8.273 8.518 8.273 4.704 0 8.518-3.704 8.518-8.273 0-4.57-3.814-8.273-8.518-8.273zm0 3.309c2.823 0 5.11 2.222 5.11 4.964 0 2.741-2.287 4.964-5.11 4.964-2.823 0-5.111-2.223-5.111-4.964 0-2.742 2.288-4.964 5.11-4.964z" fill="#9027B0" fill-rule="evenodd"></path></svg>' .
    "\r\n\t\t\t\t\t\t\t\t" .
    '<span class="box__main-text">Adicionar fotos</span>' .
    "\r\n\t\t\t\t\t\t\t\t" .
    '<span class="box__info-text"> JPG, GIF e PNG somente </span>' .
    "\r\n\t\t\t\t\t\t\t" .
    '</div>' .
    "\r\n\t\t\t\t\t\t\t" .
    '<input style="display:none;" type="file" accept=".gif, .jpg, .jpeg, .png" id="image_gallery" name="image_gallery[]" multiple />' .
    "\r\n\t\t\t\t\t\t" .
    '</span>' .
    "\r\n\t\t\t\t\t\t" .
    '<div class="drope-files">' .
    "\r\n\t\t\t\t\t\t\t";
$image_gallery = isset($image_gallery) ? $image_gallery : '';

if ($image_gallery) {
    $image_gallery = json_decode($image_gallery, true);
    echo "\r\n\t\t\t\t\t\t\t\t";

    foreach ($image_gallery as $image) {
        echo "\t\t\t\t\t\t\t\t\t" . '<span class="pip">' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '<img class="imageThumb" src="';
        echo BASE_URL;
        echo $image;
        echo '" title=""/>' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '<input type="hidden" name="on-gallery[]" value="';
        echo $image;
        echo '">' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '<br/>' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '<span class="remove">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<svg width=\'25\' height=\'25\' viewBox=\'0 0 25 25\' xmlns=\'http://www.w3.org/2000/svg\' class=\'s\'><g transform=\'translate(.317)\' fill=\'none\' fill-rule=\'evenodd\'><rect fill=\'#323232\' opacity=\'.99\' width=\'24.503\' height=\'24.33\' rx=\'12.165\'></rect><path d=\'M12.266 11.134L7.992 6.86c-.301-.3-.783-.3-1.054 0-.3.299-.3.777 0 1.046l4.275 4.274-4.305 4.244c-.3.3-.3.778 0 1.047.301.298.783.298 1.054 0l4.304-4.245 4.275 4.245c.3.298.782.298 1.053 0 .271-.3.301-.778 0-1.047L13.32 12.18l4.274-4.244c.301-.3.301-.777 0-1.046-.27-.3-.752-.3-1.053-.03l-4.275 4.274z\' fill=\'#FFF\'></path></g></svg>' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t\t\t\t";
    }

    echo "\t\t\t\t\t\t\t";
}

echo "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t" . '</div>' . "\r\n\t\t\t\t" . '<!-- end galeria -->' . "\r\n\t\t\t" . '</div>' . "\r\n\t\t" . '</div>' . "\r\n\r\n\r\n\t\t" . '<div id="tab3" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' . "\r\n\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Utilizar descontos nesse campanha?</span>' . "\t\r\n\t\t\t" . '</label>' . "\r\n\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t" . '<input type="checkbox" name="enable_discount" id="enable_discount" ';
echo isset($enable_discount) && $enable_discount == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t" . '<label for="enable_discount">' . "\r\n\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t" . '</label>' . "\r\n\t\t\t" . '</div>' . "\r\n\t\t\t" .

'<!-- Aqui é onde o novo input de limite de desconto é inserido -->' . "\r\n" .
'
<div style="display:flex; gap: 24px; align-items-center; margin-bottom: 24px;">
    <div>
        <label class="block mt-4 text-sm">
            <span class="text-gray-700 dark:text-gray-400">Habilitar limite de desconto?</span>
        </label>
        <div class="can-toggle" style="margin-top:4px">
            <input type="checkbox" name="enable_discount_limit" id="enable_discount_limit" ' . 
                (isset($enable_discount_limit) && $enable_discount_limit == 1 ? "checked" : "") . '>
            <label for="enable_discount_limit">
                <div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>
            </label>
        </div>
    </div>

    <div class="mt-4 mb-4" id="discount_limit_container" style="max-width: 300px;">
        <label>
            <span class="text-gray-700 dark:text-gray-400">Limite total de desconto (R$)</span>
            <input type="number" name="discount_limit" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" value="' . (isset($discount_limit) ? $discount_limit : '') . '" min="0" step="0.01">
        </label>
    </div>
</div>

<div style="margin-bottom: 32px;">
    <hr/>
</div>
' . "\r\n\r\n\t\t\t" .

'<label class="add_field block mt-4 text-sm" style="display:inline-block;">' . "\r\n\t\t\t\t" . '<span class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Adicionar desconto</span>' . "\r\n\t\t\t" . '</label>' . "\r\n\r\n\t\t\t" . '<!-- Descontos -->' . "\r\n\t\t\t" . '<div id="descontos" class="descontos">' . "\t\r\n\t\t\t\t";
$discount_qty = isset($discount_qty) ? $discount_qty : '';
$discount_amount = isset($discount_amount) ? $discount_amount : '';
if ($discount_qty && $discount_amount) {
    $discount_qty = json_decode($discount_qty, true);
    $discount_amount = json_decode($discount_amount, true);
    $discounts = [];

    foreach ($discount_qty as $qty_index => $qty) {
        foreach ($discount_amount as $amount_index => $amount) {
            if ($qty_index === $amount_index) {
                $discounts[$qty_index] = ['qty' => $qty, 'amount' => $amount];
            }
        }
    }

    echo "\t\t\t\t\t";
    $count = 0;

    foreach ($discounts as $discount) {
        ++$count;
    
        echo '<div class="grupo-desconto">';
        echo '<div class="desconto dark:border-gray-600 text-gray-700 dark:text-gray-400">';
        echo '<span class="discount-number">' . $count . '</span> Desconto';
        echo '<label class="block mt-4 text-sm">';
        echo '<span class="text-gray-700 dark:text-gray-400"> Quantidade de números:</span>';
        echo '<input type="text" name="discount_qty[]" class="discount_qty block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="10" value="' . $discount['qty'] . '">';
        echo '</label>';
        echo '<label class="block mt-4 text-sm">';
        echo '<span class="text-gray-700 dark:text-gray-400">Percentual(%) do desconto:</span>';
        echo '<input type="number" name="discount_percentage[]" class="discount_percentage block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="50" min="0" max="95" step="5" value="' . intval($discount['amount']) . '">';
        echo '</label>';

        if ($count > 1) {
            echo '<label class="remove_field flex mt-4 text-sm">';
            echo '<button class="bg-red-500 mx-auto px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Remover desconto</button>';
            echo '</label>';
        }

        echo '</div>';
        echo '</div>';
    }

    echo "\r\n\t\t\t\t\t\t";
} else {
    echo "\t\t\t\t\t\t\t" .
        '<div class="grupo-desconto">' .
        "\r\n\t\t\t\t\t\t\t\t" .
        '<div class="desconto dark:border-gray-600 text-gray-700 dark:text-gray-400">' .
        "\r\n\t\t\t\t\t\t\t\t\t" .
        '<span class="discount-number">1</span> Desconto' .
        "\r\n\t\t\t\t\t\t\t\t\t" .
        '<label class="block mt-4 text-sm">' .
        "\r\n\t\t\t\t\t\t\t\t\t\t" .
        '<span class="text-gray-700 dark:text-gray-400"> Quantidade de números:</span>' .
        "\t\r\n\t\t\t\t\t\t\t\t\t\t" .
        '<input type="text" name="discount_qty[]" class="discount_qty block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="10">' .
        "\r\n\t\t\t\t\t\t\t\t\t" .
        '</label>' .
        "\r\n\r\n\t\t\t\t\t\t\t\t\t" .
        '<label class="block mt-4 text-sm">' .
        "\r\n\t\t\t\t\t\t\t\t\t\t" .
        '<span class="text-gray-700 dark:text-gray-400">Valor do desconto:</span>' .
        "\r\n\t\t\t\t\t\t\t\t\t\t" .
        '<input type="text" name="discount_amount[]" class="discount_price block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="1.00">' .
        "\r\n\t\t\t\t\t\t\t\t\t" .
        '</label>' .
        "\r\n\t\t\t\t\t\t\t\t" .
        '</div>' .
        "\r\n\r\n\t\t\t\t\t\t\t" .
        '</div>' .
        "\r\n\r\n\t\t\t\t\t\t";
}

echo "\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '</div>' . "\r\n\r\n\r\n\t\t\t\t" . '<div id="tab4" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' . "\r\n\r\n\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Habilitar ranking?</span>' . "\t\r\n\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t\t\t" . '<input type="checkbox" name="enable_ranking" id="enable_ranking" ';
echo isset($enable_ranking) && $enable_ranking == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t\t\t" . '<label for="enable_ranking">' . "\r\n\t\t\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t" . '<div class="ranking_qty">' . "\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Mostrar a quantidade de bilhetes comprados?</span>' . "\t\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t\t\t\t" . '<input type="checkbox" name="enable_ranking_show" id="enable_ranking_show" ';
echo isset($enable_ranking_show) && $enable_ranking_show == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t\t\t\t" . '<label for="enable_ranking_show">' . "\r\n\t\t\t\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t\t\t" . 'Tipo de Ranking' . "\r\n\t\t\t\t\t\t\t" . '</span>' . "\r\n\t\t\t\t\t\t\t" . '<select name="ranking_type" id="ranking_type" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">' . "\r\n\t\t\t\t\t\t\t\t" . '<option value="1" ';
echo isset($ranking_type) && $ranking_type == '1' ? 'selected' : '';
echo '>Total</option>' . "\r\n\t\t\t\t\t\t\t\t" . '<option value="2" ';
echo isset($ranking_type) && $ranking_type == '2' ? 'selected' : '';
echo '>Diário</option>' . "\r\n\t\t\t\t\t\t\t" . '</select>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Deseja mostrar quantos compradores?</span>' . "\r\n\t\t\t\t\t\t\t" . '<input name="ranking_qty" id="ranking_qty"' . "\r\n\t\t\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t" . 'placeholder="1" value="';
echo isset($ranking_qty) ? $ranking_qty : '';
echo '" />' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Mensagem da promoção do ranking *</span>' . "\r\n\t\t\t\t\t\t\t" . '<input name="ranking_message" id="ranking_message"' . "\r\n\t\t\t\t\t\t\t" . 'class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"' . "\r\n\t\t\t\t\t\t\t" . 'placeholder="Quem comprar mais cotas, 1º lugar ganha: R$ " value="';
echo isset($ranking_message) ? $ranking_message : 'Quem comprar mais cotas, 1º lugar ganha: R$';
echo '" />' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '<div id="tab5" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' . "\r\n\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Exibir barra de progresso?</span>' . "\t\r\n\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '<div class="can-toggle">' . "\r\n\t\t\t\t\t\t" . '<input type="checkbox" name="enable_progress_bar" id="enable_progress_bar" ';
echo isset($enable_progress_bar) && $enable_progress_bar == 1 ? 'checked' : '';
echo '>' . "\r\n\t\t\t\t\t\t" . '<label for="enable_progress_bar">' . "\r\n\t\t\t\t\t\t\t" . '<div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>' . "\r\n\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '<div id="tab6" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' . "\r\n\r\n\t\t\t\t\t\r\n\t\t\t\t\t" . '<label class="add_field_ block mt-4 text-sm" style="display:inline-block;">' . "\r\n\t\t\t\t\t\t" . '<span class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Adicionar ganhador</span>' . "\r\n\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t" . '<!-- Descontos -->' . "\r\n\t\t\t\t\t" . '<div id="ganhadores" class="ganhadores">' . "\t\r\n\t\t\t\t\t\t";
$winners_qty = 5;
$draw_number = isset($draw_number) ? $draw_number : '';
if ($winners_qty && $draw_number) {
    $draw_winner = json_decode($draw_winner, true);
    $draw_number = json_decode($draw_number, true);
    $winners = [];

    foreach ($draw_winner as $qty_index => $name) {
        foreach ($draw_number as $amount_index => $number) {
            if ($qty_index === $amount_index) {
                $winners[$qty_index] = ['name' => $name, 'number' => $number];
            }
        }
    }

    echo "\t\t\t\t\t\t\t";
    $count = 0;

    foreach ($winners as $winner) {
        ++$count;
        echo "\t\t\t\t\t\t\t\t" . '<div class="grupo-ganhador">' . "\r\n\t\t\t\t\t\t\t\t\t" . '<div class="ganhador dark:border-gray-600 text-gray-700 dark:text-gray-400">' . "\t\t\t\t\t\t\t\t\r\n\t\t\t\t\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400"> Telefone ganhador - ';
        echo $count;
        echo 'º prêmio</span>' . "\t\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<input type="number" name="draw_name[]" class="draw_number block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Telefone do ganhador" value="';
        echo $winner['name'];
        echo '">' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Número/grupo sorteado - ';
        echo $count;
        echo 'º prêmio</span>' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<input type="text" name="draw_number[]" class="draw_number block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Número ou grupo sorteado" value="';
        echo $winner['number'];
        echo '">' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t\t\t\t";

        if (1 < $count) {
            echo "\t\t\t\t\t\t\t\t\t\t" . '<label class="remove_field_ block mt-4 text-sm" style="margin-block:20px;">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<span class="bg-red-500 px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Remover ganhador</button>' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t\t\t\t";
        }

        echo "\t\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t\t";
    }

    echo "\r\n\t\t\t\t\t\t\t\t";
} else {
    echo "\t\t\t\t\t\t\t\t\t" . '<div class="grupo-ganhador">' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '<div class="ganhador dark:border-gray-600 text-gray-700 dark:text-gray-400">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400"> Telefone ganhador - 1º prêmio</span>' . "\t\r\n\t\t\t\t\t\t\t\t\t\t\t\t" . '<input type="number" name="draw_name[]" class="draw_number block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Telefone do ganhador" value="';
    echo $winner['name'];
    echo '">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\r\n\t\t\t\t\t\t\t\t\t\t\t" . '<label class="block mt-4 text-sm">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t\t" . '<span class="text-gray-700 dark:text-gray-400">Número/grupo sorteado - 1º prêmio:</span>' . "\r\n\t\t\t\t\t\t\t\t\t\t\t\t" . '<input type="text" name="draw_number[]" class="draw_number block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Número ou grupo sorteado">' . "\r\n\t\t\t\t\t\t\t\t\t\t\t" . '</label>' . "\r\n\t\t\t\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t\t\t\t" . '</div>' . "\r\n\t\t\t\t\t\t\t";
}

echo "\t\t\t\t\t\t" . '</div>' . "\r\n\r\n\r\n\t\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '</div>' . "\r\n\r\n\t\t\t\t" . '<div id="tab7" class="tabcontent text-gray-700 dark:text-gray-400 hidden">' .  "\r\n\r\n\r\n\r\n\r\n\t\t\t\t"; ?>


<label class="block mt-4 text-sm">
	<span class="text-gray-700 dark:text-gray-400">
		Cotas Premiadas
		<p style="font-size: 13px; color: orange;">
			Digite o número da cota e pressione enter para adicionar
		</p>
	</span>
	<input type="text" id="tags-input" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-input focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" placeholder="Pressione Enter para adicionar uma cota">
	<div id="tags-container" class="mt-2">
		<?php
		if (isset($cotas_premiadas)) {
			$cotas_premiadas_array = explode(',', $cotas_premiadas);
			$premios = explode(',', $cotas_premiadas_premios);

			foreach ($cotas_premiadas_array as $cota) {
				$premio = array_shift($premios);
				$premio = explode(':', $premio);
				$tipo = $premio[2];

				$premio = $premio[1];

				if ($cota != '') {
					echo "<div id='$cota' data-premio='$premio' data-tipo='premiada'  class='tag premiada'>$cota<span class='remove-tag'>x</span></div>";
				}
			}
		}
		?>
	</div>
	<input type="hidden" name="cotas_premiadas" id="cotas_premiadas" value="<?= isset($cotas_premiadas) ? $cotas_premiadas : '' ?>">
</label>

<label class="block mt-4 text-sm">
	<span class="text-gray-700 dark:text-gray-400">
		Premiações

	</span>
	<input type="hidden" name="cotas_premiadas_premios" id="cotas_premiadas_premios" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-input focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" value="<?= isset($cotas_premiadas_premios) ? $cotas_premiadas_premios : '' ?>" placeholder="012345:Pix no valor R$1000" />
	<div id="premios-container" class="mt-2">
		<?php
		if (isset($cotas_premiadas_premios)) {
			$cotas_premiadas_premios_array = explode(',', $cotas_premiadas_premios);
			foreach ($cotas_premiadas_premios_array as $cota) {
				$id = explode(':', $cota);
				$tipo= trim($id[2]);

				$cota = trim($id[0]) . ':' . trim($id[1]);
				$id = trim($id[0]);
				if ($cota != '' && $cota != ':') {
					echo "<div id='p$id' data-tipo='premiada' data-premio='$cota'  class='tag  premiada'>$cota <span class='remove-premio'>x</span></div>";
				}
			}
		}
		?>
	</div>
</label>
<label class="block mt-4 text-sm qtd-minima">
	<span class="text-gray-700 dark:text-gray-400">Descrição</span>
	<input name="cotas_premiadas_descricao" id="cotas_premiadas__descricao" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" value="<?php echo isset($cotas_premiadas_descricao) ? $cotas_premiadas_descricao : ''; ?>" placeholder="Além do prêmio principal, temos cotas premiadas esperando por você. " />
</label>

<label class="block mt-4 text-sm">
    <span class="text-gray-700 dark:text-gray-400 ">Habilitar bloqueio de cotas?</span>
</label>
<div class="can-toggle" style="margin-top:4px">
    <input
	 <?php echo isset($status_auto_cota) && $status_auto_cota == 1 ? 'checked' : '' ?>

	type="checkbox" name="status_auto_cota" id="status_auto_cota" value="<?php echo isset($status_auto_cota) ? $status_auto_cota : ''?> ">
    <label for="status_auto_cota">
        <div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>
    </label>

</div>

<div class="block glass mt-4 text-sm status_cotas" style="">
    <span class="text-gray-700 dark:text-gray-400 ">
        Cotas bloqueadas
    </span>
    <p id="mensagem_porcentagem" style="color:orange" class="italic  text-xs"> Apague a cota que deseja liberar para
        venda
    </p>

	<div id="tipo-container" class="mt-2">
		<?php
		if (isset($tipo_auto_cota)) {
			$tipo_auto_cota_array = explode(',', $tipo_auto_cota);
			foreach ($tipo_auto_cota_array as $cota) {
				$id = explode(':', $cota);

				$id = $id[0];
				if ($cota != '') {
					echo "<div id='t$id' class='tag'>$cota <span class='remove-tipo'>x</span></div>";
				}
			}
		}
		?>
	</div>



    <input type="hidden" name="tipo_auto_cota" id="tipo_auto_cota" 
	value="<?php echo isset($tipo_auto_cota) ? $tipo_auto_cota : ''?> "
        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
        placeholder="ex: 12345,83474,78347"  style="margin-top:4px">
</div>
<label class="block mt-4 text-sm">
    <span class="text-gray-700 dark:text-gray-400">Habilitar maior e menor
        cota?</span>
</label>
<div style="margin-top:4px" class="can-toggle">
    <input type="checkbox" name="quantidade_auto_cota" id="quantidade_auto_cota"
	 					<?php echo isset($quantidade_auto_cota) && $quantidade_auto_cota == 1 ? 'checked' : '' ?> 					
						value="<?php echo isset($quantidade_auto_cota) ? $quantidade_auto_cota : ''?> ">
    <label for="quantidade_auto_cota">
        <div class="can-toggle__switch" data-checked="Sim" data-unchecked="Não"></div>
    </label>
</div>
    </div>
    
<?php
echo <<<HTML
<div style="margin-top:20px;">
    <button form="product-form" class="px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
        Salvar
    </button>
</div>

</form>

</div>

</div>

</main>
<span id="openModal" href="javascript:void(0)" @click="openModal"></span>
<div x-show="isModalOpen" 
     x-transition:enter="transition ease-out duration-150" 
     x-transition:enter-start="opacity-0" 
     x-transition:enter-end="opacity-100" 
     x-transition:leave="transition ease-in duration-150" 
     x-transition:leave-start="opacity-100" 
     x-transition:leave-end="opacity-0" 
     class="fixed inset-0 z-30 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center" 
     style="display: none;">
    <!-- Modal -->
    <div x-show="isModalOpen" 
         x-transition:enter="transition ease-out duration-150" 
         x-transition:enter-start="opacity-0 transform translate-y-1/2" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition ease-in duration-150" 
         x-transition:leave-start="opacity-100 transform translate-y-1/2" 
         @click.away="closeModal" 
         @keydown.escape="closeModal" 
         class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl" 
         role="dialog" id="modal" style="display: none;">
        <header class="flex justify-end">
            <button class="inline-flex items-center justify-center w-6 h-6 text-gray-400 transition-colors duration-150 rounded dark:hover:text-gray-200 hover:text-gray-700 closeM" aria-label="close" @click="closeModal">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" role="img" aria-hidden="true">
                    <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
                </svg>
            </button>
        </header>
        <div class="mt-4 mb-6">
            <p class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">
                Parabéns!
            </p>
            <p class="text-sm text-gray-700 dark:text-gray-400">
                Alterações salvas com sucesso!
            </p>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
<script>
    var pageToken = 'manage_product';
    $("#tabs a").click(function() {
        var selectedTab = $(this).attr("href");
        $("#tabs a").removeClass("active-tab");
        $(this).addClass("active-tab");
        $(".tabcontent").hide();
        $(selectedTab).show();
        localStorage.setItem('selectedTab_' + pageToken, pageToken + '_' + selectedTab);
        return false;
    });

    $(document).on('input', '.discount_percentage', function() {
        let value = $(this).val();
        value = value.replace(/[^0-9.]/g, '');

        // Limita a duas casas decimais, se necessário
        if (value.indexOf('.') !== -1) {
            value = value.substring(0, value.indexOf('.')) + value.substring(value.indexOf('.'), value.indexOf('.') + 3);
        }

        // Define o valor máximo como 95
        if (parseFloat(value) > 95) {
            value = 95;
        }

        $(this).val(value);
    });


    $(document).on('input', '.discount_qty', function() {
        $('.discount_qty').keypress(function(event) {
            var charCode = (event.which) ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
        });
    });

    $(document).ready(function(){
        if($('#type_of_draw').val() > 1){
            if($('#type_of_draw').val() == 2){
                $('.qtd-numeros').show();
            } else {
                $('.qtd-numeros').hide();
            }
            $('.qtd-minima').hide();
            $('.qtd-maxima').hide();
            $('.qtd-select').hide();
        } else {
            $('.qtd-numeros').show();
            $('.qtd-minima').show();
            $('.qtd-maxima').show();
            $('.qtd-select').show();
        }

        $('#min_purchase, #max_purchase, .discount_qty, #sale_qty, #ranking_qty, #draw_number').keypress(function(event) {
            var charCode = (event.which) ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
        });

        jQuery("#price, .discount_price, #sale_price").mask("#.##0,00", {reverse: true});

        $('.view-email').each(function() {
            var originalText = $(this).text();
            $(this).data('original-text', originalText);
            $(this).text('**********');
        });

        $('.view-phone').each(function() {
            var originalText = $(this).text();
            $(this).data('original-text', originalText);
            $(this).text('**********');
        });

        $('#view-email').click(function() {
            $('.view-email').each(function() {
                var originalText = $(this).data('original-text');
                if ($(this).text() === '**********') {
                    $(this).text(originalText);
                } else {
                    $(this).text('**********');
                }
            });
        });

        $('#view-phone').click(function() {
            $('.view-phone').each(function() {
                var originalText = $(this).data('original-text');
                if ($(this).text() === '**********') {
                    $(this).text(originalText);
                } else {
                    $(this).text('**********');
                }
            });
        });

        var storedTab = localStorage.getItem('selectedTab_' + pageToken);
        if (storedTab) {
            var selectedTab = storedTab.substring(pageToken.length + 1);
            $("#tabs a").removeClass("active-tab");
            $(selectedTab).addClass("active-tab");
            $(".tabcontent").hide();
            $(selectedTab).show();
        }

        function updateDiscountNumbers() {
            $('.grupo-desconto').each(function(i, el) {
                $(this).find('.discount-number').text(i+1);
            });
        }

        var max_fields = 4;
        var wrapper = $("#descontos");
        var add_button = $(".add_field");
        var discounts = $('.grupo-desconto').length;
        if(discounts > 3){
            $(".add_field").hide();
        }
        var x = discounts;

        updateDiscountNumbers();

        $(add_button).click(function(e) {
            e.preventDefault();
            var currentCount = $('.grupo-desconto').length;
            if (currentCount < max_fields) {
                // Ao adicionar um desconto, não use x. Apenas adicione o HTML
                // e depois chame updateDiscountNumbers.
                $(wrapper).append(
                    '<div class="grupo-desconto">' +
                        '<div class="desconto dark:border-gray-600 text-gray-700 dark:text-gray-400">' +
                            // Coloque um placeholder, pois logo chamaremos updateDiscountNumbers
                            '<span class="discount-number"></span> Desconto' +
                            '<label class="block mt-4 text-sm">' +
                                '<span class="text-gray-700 dark:text-gray-400">Quantidade de números:</span>' +
                                '<input type="text" name="discount_qty[]" class="discount_qty block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="">' +
                            '</label>' +
                            '<label class="block mt-4 text-sm">' +
                                '<span class="text-gray-700 dark:text-gray-400">Percentual(%) do desconto:</span>' +
                                '<input type="number" name="discount_percentage[]" class="discount_percentage discount_price block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" min="0" max="95" step="5" placeholder="">' +
                            '</label>' +
                            '<label class="remove_field flex mt-4 text-sm">' +
                                '<button class="bg-red-500 px-5 py-3 font-medium leading-5 text-white mx-auto transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Remover desconto</button>' +
                            '</label>' +
                        '</div>' +
                    '</div>'
                );
                // Após adicionar, renumere todos
                updateDiscountNumbers();
            }
            if ($('.grupo-desconto').length == max_fields) {
                $('.add_field').hide();
            }
        });

        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.grupo-desconto').remove();
            // Mostre novamente o botão de adicionar se quiser
            if ($('.grupo-desconto').length < max_fields) {
                $('.add_field').show();
            }
            // Após remover, renumere todos
            updateDiscountNumbers();
        });

        if($('#enable_discount').is(":checked")){
            $('.descontos, .add_field').show();
            $('.enable_cumulative_discount').show();
        } else {
            $('.descontos, .add_field').hide();
            $('.enable_cumulative_discount').hide();
        }

        $('#enable_discount').change(function() {
            if($('#enable_discount').is(":checked")){
                $('.descontos, .add_field').show();
                $('.enable_cumulative_discount').show();
            } else {
                $('.descontos, .add_field').hide();
                $('.enable_cumulative_discount').hide();
            }
        });

        var max_fields_ = 5;
        var wrapper_ = $("#ganhadores");
        var add_button_ = $(".add_field_");
        var winners = $('.grupo-ganhador').length;
        if(winners > 3){
            $(".add_field_").hide();
        }
        var x = winners;

        $(add_button_).click(function(e) {  
            e.preventDefault();
            if (x < max_fields_) {
                x++;
                $(wrapper_).append('<div class="grupo-ganhador"><div class="ganhador dark:border-gray-600 text-gray-700 dark:text-gray-400"> <label class="block mt-4 text-sm"><span class="text-gray-700 dark:text-gray-400">Telefone ganhador - '+x+'º prêmio:</span><input type="text" name="draw_name[]" class="draw_name block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Telefone do ganhador"></label> <label class="block mt-4 text-sm"> <span class="text-gray-700 dark:text-gray-400">Número/grupo sorteado - '+x+'º prêmio:</span> <input type="text" name="draw_number[]" class="draw_number block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Número ou grupo sorteado"> </label><label class="remove_field_ block mt-4 text-sm"><span class="bg-red-500 px-5 py-3 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Remover ganhador</span></label><br></div></div>');
            }
            if(x == max_fields_){
                $('.add_field_').hide();
            }
        });

        $(wrapper_).on("click", ".remove_field_", function(e) {
            $('.add_field_').show();
            e.preventDefault();
            $(this).parent('div').remove();
            x--;
        });

        if($('#enable_ranking').is(":checked")){
            $('.ranking_qty').show();
        } else {
            $('.ranking_qty').hide();
        }

        $('#enable_ranking').change(function() {
            if($('#enable_ranking').is(":checked")){
                $('.ranking_qty').show();
            } else {
                $('.ranking_qty').hide();
            }
        });

        if($('#enable_sale').is(":checked")){
            $('.sale_qty').show();
        } else {
            $('.sale_qty').hide();
        }

        $('#enable_sale').change(function() {
            if($('#enable_sale').is(":checked")){
                $('.sale_qty').show();
            } else {
                $('.sale_qty').hide();
            }
        });

        $('#type_of_draw').change(function() {
            if($('#type_of_draw').val() > 1){
                if($('#type_of_draw').val() == 2){
                    $('.qtd-numeros').show();
                } else {
                    $('.qtd-numeros').hide();
                }
                $('.qtd-minima').hide();
                $('.qtd-maxima').hide();
                $('.qtd-select').hide();
            } else {
                $('.qtd-numeros').show();
                $('.qtd-minima').show();
                $('.qtd-maxima').show();
                $('.qtd-select').show();
            }
        });

        if($('#private_draw').is(":checked")){
            $('#featured_draw').prop('checked', false);
        }
        $('#private_draw').change(function() {
            if($('#private_draw').is(":checked")){
                $('#featured_draw').prop('checked', false);
            }
        });

        if($('#featured_draw').is(":checked")){
            $('#private_draw').prop('checked', false);
        }
        $('#featured_draw').change(function() {
            if($('#featured_draw').is(":checked")){
                $('#private_draw').prop('checked', false);
            }
        });

        $('.show_logo').hide();
HTML;

if (!empty($image_path)) {
    echo <<<HTML
    $('.show_logo').show();
    $('.add-logo').hide();
HTML;
}

echo <<<HTML
    customFile1.onchange = evt => {
        const [file] = customFile1.files;
        if (file) {
            loadlogo.src = URL.createObjectURL(file);
            $('.show_logo').show();
            $('.add-logo').hide();
        }
    }

    $('.remove-logo').click(function(e){
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        $('.show_logo').hide();
        $('.add-logo').show();          
        $('#customFile1').val('');          
    });    

    $('.remove').click(function(e){
        $(this).parent(".pip").remove();
        $(".add_image").show(); 
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
    }); 

    if($(".pip").length > 5){
        $(".add_image").hide();
    }

    if (window.File && window.FileList && window.FileReader) {
        $("#image_gallery").on("change", function(e) {
            let files = e.target.files;
            filesLength = files.length;
            var maxImages = 6;
            var pipLength = $(".pip").length;
            var remainingImages = maxImages - pipLength;
            var maxFiles = Math.min(remainingImages, filesLength);

            var filesInput = document.getElementById("image_gallery");
            var filesList = filesInput.files;

            var newFilesList = new DataTransfer();

            for (var i = 0; i < maxFiles; i++) {
                newFilesList.items.add(filesList[i]);
            }
            filesInput.files = newFilesList.files;

            for (var i = 0; i < maxFiles; i++) {
                var f = files[i];
                var fileReader = new FileReader();
                fileReader.onload = (function(e) {
                    var file = e.target;  

                    $('.drope-files').append("<span class=\"pip\">" +
                        "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
                        "<br/><span class=\"remove\"><svg width='25' height='25' viewBox='0 0 25 25' xmlns='http://www.w3.org/2000/svg' class='s'><g transform='translate(.317)' fill='none' fill-rule='evenodd'><rect fill='#323232' opacity='.99' width='24.503' height='24.33' rx='12.165'></rect><path d='M12.266 11.134L7.992 6.86c-.301-.3-.783-.3-1.054 0-.3.299-.3.777 0 1.046l4.275 4.274-4.305 4.244c-.3.3-.3.778 0 1.047.301.298.783.298 1.054 0l4.304-4.245 4.275 4.245c.3.298.782.298 1.053 0 .271-.3.301-.778 0-1.047L13.32 12.18l4.274-4.244c.301-.3.301-.777 0-1.046-.27-.3-.752-.3-1.053-.03l-4.275 4.274z' fill='#FFF'></path></g></svg></span>" +
                        "</span>");

                    if($(".pip").length == 6){
                        $(".add_image").hide();
                    }

                    $(".remove").click(function(e){
                        $(this).parent(".pip").remove();
                        $(".add_image").show(); 
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                    }); 

                });
                fileReader.readAsDataURL(f);
            }
        });
    } else {
        alert("Your browser doesn't support the File API");
    }

    $('#product-form').submit(function(e){
        e.preventDefault();
        var _this = $(this);
        $('.err-msg').remove();

        // Verifica cada grupo de desconto antes do envio
        $('.grupo-desconto').each(function(){
            var q = $(this).find('[name="discount_qty[]"]').val().trim();
            var p = $(this).find('[name="discount_percentage[]"], [name="discount_amount[]"]').val();
            
            if((q === '' || q === undefined) || (p === '' || p === undefined)){
                $(this).remove();
            }
        });

        $.ajax({
            url: _base_url_ + "class/Main.php?action=save_product_sys",
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            dataType: 'json',
            error: err => {
                console.log(err);
                alert("[AP03] - An error occurred");
            },
            success: function(resp){
                if(typeof resp == 'object' && resp.status == 'success'){
                    $('#openModal').click();
                    setTimeout(function() {
                        location.replace('./?page=products/manage_product&id=' + resp.pid);
                    }, 1000);
                } else if(resp.status == 'failed' && !!resp.msg){
                    alert(resp.msg);
                } else {
                    alert("[AP04] - An error occurred");
                    console.log(resp);
                }
            }
        });
    })
});
</script>
HTML;
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
		$('#quantidade_auto_cota').on('change', function() {
            if($(this).is(':checked')){
                $(this).val(1);
            }else{
                $(this).val(0);
            }
		});
		var status_auto_cota = document.getElementById('status_auto_cota');
		if (status_auto_cota.checked) {
			$('.status_cotas').show();
		} else {
			$('.status_cotas').hide();
		}

        document.getElementById('status_auto_cota').addEventListener('change', function() {
            if ($(this).is(':checked')) {
                $(this).val(1);
                $('.status_cotas').show();
            } else {
                $(this).val(0);
                $('.status_cotas').hide();
            }
        });

        document.getElementById('cotas_premiadas').addEventListener('change', function(e) {
            var new_value = $(this).val();
            $('#tipo_auto_cota').val(new_value);
        });


		function updateHiddenInput() {
            var tags = [];
            var premios = [];
            $('#tags-container .tag').each(function() {
                var tagText = $(this).text().slice(0, -1);
                tagText = tagText.trim();
                tags.push(tagText);
                premios.push(tagText + ':' + $(this).attr('data-premio') + ':premiada' )
            });
            $('#cotas_premiadas').val(tags.join(','));
			$('#tipo_auto_cota').val(tags.join(','));
            $('#cotas_premiadas_premios').val(premios.join(','));
        }

        $('#tags-input').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                var tagText = $(this).val().trim();
				var tipoText = 'premiada';
				var premioText = prompt('Digite o prêmio para a cota "' + tagText + '":');
                if (premioText === null || premioText === '') {
                    return 
                }

                if (premioText.includes(':')) {
                    alert('O prêmio não pode conter o caractere ":"');
                    return;
                }
                if(premioText.includes(',')){
                    premioText = premioText.replace(/,/g, '.');
                }

                var isDuplicate = false;
                $('#tags-container .tag').each(function() {
                    if ($(this).text().slice(0, -1) === tagText) {
                        isDuplicate = true;
                        return false;
                    }
                });

                if (tagText !== '' && !isDuplicate) {
                    $('#tags-container').append('<span id="' + tagText + '" class="tag premiada" data-tipo="premiada" data-premio="' +
                        premioText + '">' + tagText + '<span class="remove-tag">x</span></span>');
                    $('#premios-container').append('<span id="p' + tagText + '" class="tag premiada" data-tipo="premiada">' +
                        tagText + ':' + premioText + '<span class="remove-premio">x</span></span>');

					$('#tipo-container').append('<span id="t' + tagText + '" class="tag" data-tipo="premiada">' + tagText + '<span class="remove-tipo">x</span></span>');
                    $(this).val('');
                    updateHiddenInput();
                } else if (isDuplicate) {
                    alert('Tag duplicada não pode ser adicionada.');
                }
            }
        });

        $(document).on('click', '.remove-tag, .remove-premio', function() {
            var tagText = $(this).parent().text().slice(0, -1);
            if (tagText.includes(':')) {
                tagText = tagText.split(':')[0];
            }
            $('#' + tagText).remove();
            $(this).parent().remove();

            $('#p' + tagText).remove();

            var tags = [];
            var premios = [];
            $('#tags-container .tag').each(function() {
                var tagText = $(this).text().slice(0, -1);
                tags.push(tagText);
                premios.push(tagText + ':' + $(this).attr('data-premio') + ':premiada')
            })
            $('#cotas_premiadas').val(tags.join(','));
			$('#tipo_auto_cota').val(tags.join(','));
            $('#cotas_premiadas_premios').val(premios.join(','));
        })

		$('#tipo-container').on('click', '.remove-tipo', function() {
			var tipos = [];
			$('#tipo-container .tag').each(function() {
				var tipoText = $(this).text().slice(0, -1);
				tipos.push(tipoText);
			});
			var tagText = $(this).parent().text().slice(0, -1);
			$(this).parent().remove();

			$('#t' + tagText).remove();
            tipos = tipos.filter(function(item) {
                return item !== tagText;
            });

			$('#tipo_auto_cota').val(tipos.join(','));
		})

        // start: discount limit
            const enableDiscountLimit = document.getElementById('enable_discount_limit');
            const discountLimitContainer = document.getElementById('discount_limit_container');

            function toggleDiscountLimitContainer() {
                if (enableDiscountLimit.checked) {
                    discountLimitContainer.style.display = 'block';
                } else {
                    discountLimitContainer.style.display = 'none';
                }
            }

            // Executa ao carregar a página
            toggleDiscountLimitContainer();

            // Executa ao clicar no checkbox
            enableDiscountLimit.addEventListener('change', toggleDiscountLimitContainer);
        //end: discount limit
    });
</script>
