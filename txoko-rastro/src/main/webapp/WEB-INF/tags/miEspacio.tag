<%@ tag description="Título y pestañas de la zona personal" pageEncoding="UTF-8" %>
<%@ attribute name="activa" required="true" %>
<h1>Mi espacio en El Rastro</h1>
<nav class="tabs" aria-label="Mi espacio">
    <a href="mis-libros.jsp" ${activa == 'libros' ? 'aria-current="page"' : ''}>Mis libros en venta</a>
    <a href="mis-compras.jsp" ${activa == 'compras' ? 'aria-current="page"' : ''}>Mis compras</a>
</nav>
